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
 * Decides which pages and which users are tracked.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tracking_policy {
    /** @var string[] Layouts of the administration, and of what is not a page for a visitor. */
    protected const LAYOUTS = ['admin', 'embedded', 'maintenance', 'popup', 'print', 'redirect'];

    /** @var string Pages about one person. Their title holds a name, which Matomo would record. */
    protected const PERSONAL_PATHS = '#^/(user/(?!index\.php)|message/|grade/|report/|notes/|blog/|admin/'
        . '|badges/(badge|mybadges|recipients)|mod/forum/user\.php|mod/[a-z0-9_]+/report\.php'
        . '|mod/quiz/(comment|reviewquestion)\.php|mod/bigbluebuttonbn/guest|local/matomositekit/(?!optout))#';

    /** @var string[] Parameters that hold a credential or name a person. */
    protected const SECRET_PARAMETERS = [
        'sesskey', 'token', 'wstoken', 'authtoken', 'key', 'secret', 'hash', 'password',
        'user', 'userid', 'username', 'email',
    ];

    /** @var string[] Parameters of the links sent by email, in the login pages. */
    protected const LOGIN_PARAMETERS = ['data', 's', 'p'];

    /**
     * Whether the page may be tracked.
     *
     * @param string $layout Layout of the page.
     * @param string $path Path of the page in Moodle.
     * @param string[] $parameters Names of the URL parameters.
     * @return bool
     */
    public static function is_page_trackable(string $layout, string $path, array $parameters): bool {
        // The policies of the site are the only public pages of the administration.
        $personal = preg_match(self::PERSONAL_PATHS, $path) && !str_starts_with($path, '/admin/tool/policy/view');
        if ($personal || in_array($layout, self::LAYOUTS, true)) {
            return false;
        }
        // The teacher looks for a student there.
        if (str_starts_with($path, '/mod/assign/') && str_starts_with((string) ($parameters['action'] ?? ''), 'grad')) {
            return false;
        }
        $secrets = preg_match('#^/(login|badges)/#', $path)
            ? array_merge(self::SECRET_PARAMETERS, self::LOGIN_PARAMETERS)
            : self::SECRET_PARAMETERS;
        if (array_intersect($secrets, array_keys($parameters))) {
            return false;
        }
        foreach (preg_split('/\R/', config::get('excludedpaths'), -1, PREG_SPLIT_NO_EMPTY) as $pattern) {
            $pattern = '/' . ltrim(trim($pattern), '/');
            if ($pattern !== '/' && preg_match('#^' . str_replace('\*', '.*', preg_quote($pattern, '#')) . '$#i', $path)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Whether the current user may be tracked.
     *
     * @param \context $context Context of the page, roles depend on it.
     * @return bool
     */
    public static function is_user_trackable(\context $context): bool {
        // The visit would belong to someone who is not there.
        if (\core\session\manager::is_loggedinas()) {
            return false;
        }
        if (!isloggedin() || isguestuser()) {
            return true;
        }
        if (is_siteadmin()) {
            return !config::get('excludeadmins');
        }
        $excluded = array_map('intval', explode(',', config::get('excludedroles')));
        return !array_intersect(self::role_ids($context), $excluded);
    }

    /**
     * Roles of the current user in a context and above, already in the session.
     *
     * @param \context $context
     * @return int[]
     */
    public static function role_ids(\context $context): array {
        global $USER;

        if (!isset($USER->access)) {
            load_all_capabilities();
        }
        $ids = [];
        foreach ($context->get_parent_context_paths(true) as $path) {
            $ids = array_merge($ids, array_values($USER->access['ra'][$path] ?? []));
        }
        return array_values(array_unique(array_map('intval', $ids)));
    }

    /**
     * Whether consent is read from a site policy.
     *
     * @return bool
     */
    public static function requires_policy(): bool {
        return (int) config::get('consentpolicy') > 0;
    }

    /**
     * Answer of the user to the site policy that covers Matomo.
     *
     * @return bool|null Null without an answer, or when no policy is chosen.
     */
    public static function policy_consent(): ?bool {
        global $CFG, $DB, $USER;

        if (
            !self::requires_policy() || !isloggedin() || isguestuser()
            // Nobody can answer when the site has another policy handler.
            || ($CFG->sitepolicyhandler ?? '') !== 'tool_policy'
        ) {
            return null;
        }
        $version = $DB->get_field('tool_policy', 'currentversionid', ['id' => (int) config::get('consentpolicy')]);
        return $version ? \tool_policy\api::is_user_version_accepted($USER->id, $version) : null;
    }

    /**
     * Whether the visitor has used the opt-out form of Matomo, which leaves a cookie.
     *
     * @return bool
     */
    public static function has_opted_out(): bool {
        return isset($_COOKIE['mtm_consent_removed']);
    }

    /**
     * Whether the browser or the visitor objects to a request sent by the server.
     *
     * @return bool
     */
    public static function objects_to_server_tracking(): bool {
        if (self::has_opted_out()) {
            return true;
        }
        if (self::requires_policy() && self::policy_consent() !== true) {
            return true;
        }
        return config::get('donottrack')
            && (($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1');
    }

    /**
     * Pseudonymous ID of the current user.
     *
     * @return string|null
     */
    public static function user_id(): ?string {
        global $USER;

        if (!config::get('userid') || !isloggedin() || isguestuser()) {
            return null;
        }
        return hash_hmac('sha256', (string) $USER->id, config::get('useridkey'));
    }
}
