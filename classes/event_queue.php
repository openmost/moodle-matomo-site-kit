<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_matomositekit;

/**
 * Keeps what users have just done until their next page.
 *
 * Most actions end with a redirect, and some happen while the user is away: a
 * course is often completed by cron. What the current user does goes to the
 * session. The rest goes to a preference of the user, which Moodle loads anyway.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class event_queue {
    /** @var string User preference that holds the events. */
    public const PREFERENCE = 'local_matomositekit_events';

    /** @var array[] Category and action of the Matomo event, keyed by event name. */
    public const DEFINITIONS = [
        'login' => ['Auth', 'Login'],
        'logout' => ['Auth', 'Logout'],
        'sign_up' => ['Auth', 'Sign up'],
        'enrol_course' => ['Learning', 'Enrol course'],
        'complete_course' => ['Learning', 'Complete course'],
        'complete_activity' => ['Learning', 'Complete activity'],
        'earn_badge' => ['Learning', 'Earn badge'],
        'submit_assignment' => ['Learning', 'Submit assignment'],
        'start_quiz' => ['Learning', 'Start quiz'],
        'submit_quiz' => ['Learning', 'Submit quiz'],
        'submit_feedback' => ['Learning', 'Submit feedback'],
        'create_forum_post' => ['Learning', 'Create forum post'],
        'open_resource' => ['Learning', 'Open resource'],
        'purchase' => ['Ecommerce', 'Purchase'],
    ];

    /** @var string Cookie of the only event that the session cannot hold. */
    protected const LOGOUT_COOKIE = 'matomositekit_logout';

    /** @var int Events kept for one user. */
    protected const LIMIT = 10;

    /** @var int Size of a preference in the database. */
    protected const PREFERENCE_SIZE = 1333;

    /** @var int Age of an event that is not worth sending any more. */
    protected const LIFETIME = 30 * DAYSECS;

    /**
     * Adds an event.
     *
     * @param string $name Name of a defined event.
     * @param array $values Values for the dataLayer. Never add personal data.
     * @param int $userid Who did it, 0 for the current visitor.
     */
    public static function add(string $name, array $values = [], int $userid = 0): void {
        global $SESSION, $USER;

        if (!config::is_active() || !self::is_enabled($name)) {
            return;
        }
        $event = ['event' => $name, 'event_id' => self::ulid()] + $values;

        if ($userid && $userid != $USER->id) {
            self::add_to_preference($event, $userid);
            return;
        }
        if (\core\session\manager::is_loggedinas()) {
            return;
        }
        $events = $SESSION->local_matomositekit ?? [];
        // Some sites log users in as soon as they register, that is one event.
        if ($name === 'login' && in_array('sign_up', array_column($events, 'event'), true)) {
            return;
        }
        $events[] = $event;
        $SESSION->local_matomositekit = array_slice($events, -self::LIMIT);
    }

    /**
     * Notes a logout, in a cookie because the session is about to end.
     */
    public static function add_logout(): void {
        if (config::is_active() && self::is_enabled('logout')) {
            self::cookie(self::ulid(), time() + MINSECS);
        }
    }

    /**
     * Returns the events of the visitor, and forgets them.
     *
     * @return array[]
     */
    public static function pop(): array {
        global $SESSION;

        $events = [];
        $logout = $_COOKIE[self::LOGOUT_COOKIE] ?? '';
        if (is_string($logout) && preg_match('/^[0-9A-Z]{26}$/', $logout)) {
            $events[] = ['event' => 'logout', 'event_id' => $logout];
            self::cookie('', time() - HOURSECS);
        }
        if (isloggedin() && !isguestuser()) {
            $waiting = self::read_preference((string) get_user_preferences(self::PREFERENCE, ''));
            if ($waiting) {
                unset_user_preference(self::PREFERENCE);
                $events = array_merge($events, $waiting);
            }
        }
        $events = array_merge($events, $SESSION->local_matomositekit ?? []);
        unset($SESSION->local_matomositekit);
        return $events;
    }

    /**
     * Whether the settings ask for an event.
     *
     * @param string $name
     * @return bool
     */
    protected static function is_enabled(string $name): bool {
        $setting = match (self::DEFINITIONS[$name][0] ?? '') {
            'Auth' => 'accountevents',
            'Learning' => 'learningevents',
            'Ecommerce' => 'ecommerce',
            default => '',
        };
        return $setting !== '' && config::get($setting);
    }

    /**
     * Adds an event for a user who is not there.
     *
     * @param array $event
     * @param int $userid
     */
    protected static function add_to_preference(array $event, int $userid): void {
        global $DB;

        $value = $DB->get_field('user_preferences', 'value', ['userid' => $userid, 'name' => self::PREFERENCE]);
        $events = self::read_preference((string) $value);
        $events[] = $event + ['time' => time()];
        $events = array_slice($events, -self::LIMIT);
        while ($events) {
            $value = json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($value !== false && \core_text::strlen($value) <= self::PREFERENCE_SIZE) {
                set_user_preference(self::PREFERENCE, $value, $userid);
                return;
            }
            array_shift($events);
        }
    }

    /**
     * Deletes the events that are too old to be sent.
     */
    public static function clean(): void {
        global $DB;

        $preferences = $DB->get_recordset('user_preferences', ['name' => self::PREFERENCE], '', 'id, userid, value');
        foreach ($preferences as $preference) {
            if (!self::read_preference((string) $preference->value)) {
                unset_user_preference(self::PREFERENCE, $preference->userid);
            }
        }
        $preferences->close();
    }

    /**
     * Reads the events of a preference, without the old ones.
     *
     * @param string $value
     * @return array[]
     */
    protected static function read_preference(string $value): array {
        $events = array_filter((array) json_decode($value, true), static fn($event): bool => is_array($event)
            && isset(self::DEFINITIONS[$event['event'] ?? ''])
            && ($event['time'] ?? 0) > time() - self::LIFETIME);
        return array_values($events);
    }

    /**
     * Writes the cookie of the logout.
     *
     * @param string $value
     * @param int $expires
     */
    protected static function cookie(string $value, int $expires): void {
        global $CFG;

        if (headers_sent() || CLI_SCRIPT) {
            return;
        }
        setcookie(self::LOGOUT_COOKIE, $value, [
            'expires' => $expires,
            'path' => $CFG->sessioncookiepath,
            'domain' => $CFG->sessioncookiedomain,
            'secure' => is_moodle_cookie_secure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Unique ID of an event, sorted by time.
     *
     * @return string
     */
    public static function ulid(): string {
        $alphabet = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
        $time = (int) (microtime(true) * 1000);
        $ulid = '';
        for ($i = 0; $i < 10; $i++) {
            $ulid = $alphabet[$time % 32] . $ulid;
            $time = intdiv($time, 32);
        }
        for ($i = 0; $i < 16; $i++) {
            $ulid .= $alphabet[random_int(0, 31)];
        }
        return $ulid;
    }
}
