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
 * Turns Moodle events into Matomo events.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {
    /**
     * A user has logged in.
     *
     * @param \core\event\user_loggedin $event
     */
    public static function user_loggedin(\core\event\user_loggedin $event): void {
        event_queue::add('login');
    }

    /**
     * A user has logged out.
     *
     * @param \core\event\user_loggedout $event
     */
    public static function user_loggedout(\core\event\user_loggedout $event): void {
        if (!\core\session\manager::is_loggedinas()) {
            event_queue::add_logout();
        }
    }

    /**
     * An account has been created, by its owner when nobody is logged in.
     *
     * @param \core\event\user_created $event
     */
    public static function user_created(\core\event\user_created $event): void {
        if ((!isloggedin() || isguestuser()) && !WS_SERVER) {
            event_queue::add('sign_up');
        }
    }

    /**
     * A user is enrolled. Only their own choice counts, not a sync or a teacher.
     *
     * @param \core\event\user_enrolment_created $event
     */
    public static function user_enrolment_created(\core\event\user_enrolment_created $event): void {
        global $USER;

        $method = (string) ($event->other['enrol'] ?? '');
        $paid = $method === 'fee';
        // The payment service may confirm the payment without the user.
        if (!config::is_active() || (!$paid && $event->relateduserid != $USER->id)) {
            return;
        }
        $userid = (int) $event->relateduserid;
        event_queue::add('enrol_course', self::course_values($event) + ['enrol_method' => $method], $userid);
        if ($paid) {
            self::add_purchase($event, $userid);
        }
    }

    /**
     * A course has been completed.
     *
     * @param \core\event\course_completed $event
     */
    public static function course_completed(\core\event\course_completed $event): void {
        self::add('complete_course', $event, (int) $event->relateduserid);
    }

    /**
     * The completion of an activity has changed.
     *
     * @param \core\event\course_module_completion_updated $event
     */
    public static function activity_completed(\core\event\course_module_completion_updated $event): void {
        // Same values as COMPLETION_COMPLETE and COMPLETION_COMPLETE_PASS, whose library may not be loaded.
        if (in_array((int) ($event->other['completionstate'] ?? 0), [1, 2], true)) {
            self::add('complete_activity', $event, (int) $event->relateduserid);
        }
    }

    /**
     * A badge has been awarded.
     *
     * @param \core\event\badge_awarded $event
     */
    public static function badge_awarded(\core\event\badge_awarded $event): void {
        global $DB;

        if (config::is_active()) {
            $name = (string) $DB->get_field('badge', 'name', ['id' => $event->objectid]);
            $values = ['badge_id' => (int) $event->objectid, 'badge_name' => $name] + self::course_values($event);
            event_queue::add('earn_badge', $values, (int) $event->relateduserid);
        }
    }

    /**
     * An assignment has been submitted.
     *
     * @param \core\event\base $event
     */
    public static function assignment_submitted(\core\event\base $event): void {
        self::add('submit_assignment', $event, (int) $event->userid);
    }

    /**
     * A quiz has been started.
     *
     * @param \core\event\base $event
     */
    public static function quiz_started(\core\event\base $event): void {
        self::add('start_quiz', $event, (int) $event->relateduserid);
    }

    /**
     * A quiz has been submitted.
     *
     * @param \core\event\base $event
     */
    public static function quiz_submitted(\core\event\base $event): void {
        self::add('submit_quiz', $event, (int) $event->relateduserid);
    }

    /**
     * A feedback has been submitted. An anonymous one must not be linked to a visit.
     *
     * @param \core\event\base $event
     */
    public static function feedback_submitted(\core\event\base $event): void {
        if (!$event->anonymous) {
            self::add('submit_feedback', $event, (int) $event->userid);
        }
    }

    /**
     * A discussion or a reply has been posted in a forum.
     *
     * @param \core\event\base $event
     */
    public static function forum_posted(\core\event\base $event): void {
        self::add('create_forum_post', $event, (int) $event->userid);
    }

    /**
     * A file or a link has been opened, which often leaves Moodle without showing a page.
     *
     * @param \core\event\base $event
     */
    public static function resource_opened(\core\event\base $event): void {
        self::add('open_resource', $event, (int) $event->userid);
    }

    /**
     * A course has been created.
     *
     * @param \core\event\course_created $event
     */
    public static function course_created(\core\event\course_created $event): void {
        global $DB;

        if (self::annotates() && $DB->get_field('course', 'visible', ['id' => $event->objectid])) {
            task\annotate_course::queue((int) $event->objectid);
        }
    }

    /**
     * A course has been changed. Most courses are created hidden, and shown later.
     *
     * @param \core\event\course_updated $event
     */
    public static function course_updated(\core\event\course_updated $event): void {
        \cache::make('local_matomositekit', 'labels')->delete('course_' . $event->objectid);
        if (!empty($event->other['updatedfields']['visible']) && self::annotates()) {
            task\annotate_course::queue((int) $event->objectid);
        }
    }

    /**
     * The tags of a course or of an activity have changed.
     *
     * @param \core\event\base $event
     */
    public static function item_tagged(\core\event\base $event): void {
        if (in_array($event->other['itemtype'], ['course', 'course_modules'], true)) {
            $key = $event->other['itemtype'] . '_' . $event->other['itemid'];
            \cache::make('local_matomositekit', 'labels')->delete($key);
        }
    }

    /**
     * A tag or a custom field has changed, in any number of courses.
     *
     * @param \core\event\base $event
     */
    public static function labels_changed(\core\event\base $event): void {
        \cache::make('local_matomositekit', 'labels')->purge();
    }

    /**
     * Whether new courses are noted in Matomo.
     *
     * @return bool
     */
    protected static function annotates(): bool {
        return config::get('annotations') && connection::can_report();
    }

    /**
     * Adds an event about a course or an activity.
     *
     * @param string $name
     * @param \core\event\base $event
     * @param int $userid
     */
    protected static function add(string $name, \core\event\base $event, int $userid): void {
        global $USER;

        if ($userid && config::is_active() && config::get('learningevents')) {
            // A teacher may grade an activity that the student cannot see yet.
            if (
                $userid != $USER->id && $event->contextlevel == CONTEXT_MODULE
                && !\core_availability\info_module::is_user_visible((int) $event->contextinstanceid, $userid, false)
            ) {
                return;
            }
            event_queue::add($name, self::course_values($event), $userid);
        }
    }

    /**
     * Values of the course and of the activity of an event.
     *
     * @param \core\event\base $event
     * @return array
     */
    protected static function course_values(\core\event\base $event): array {
        if (!$event->courseid || $event->courseid == SITEID) {
            return [];
        }
        $course = get_course($event->courseid);
        $values = page_context::course($course);
        if ($event->contextlevel == CONTEXT_MODULE) {
            $cm = get_fast_modinfo($course)->cms[$event->contextinstanceid] ?? null;
            $values += $cm ? page_context::activity($cm) : [];
        }
        return $values;
    }

    /**
     * Adds the payment of an enrolment.
     *
     * @param \core\event\user_enrolment_created $event
     * @param int $userid
     */
    protected static function add_purchase(\core\event\user_enrolment_created $event, int $userid): void {
        global $DB;

        $payments = $DB->get_records_sql(
            "SELECT p.id, p.amount, p.currency, p.gateway
               FROM {payments} p
               JOIN {user_enrolments} ue ON ue.enrolid = p.itemid AND ue.userid = p.userid
              WHERE ue.id = :enrolment AND p.component = 'enrol_fee' AND p.paymentarea = 'fee'
           ORDER BY p.id DESC",
            ['enrolment' => $event->objectid],
            0,
            1
        );
        if ($payment = reset($payments)) {
            event_queue::add('purchase', ['ecommerce' => [
                'transaction_id' => (string) $payment->id,
                'currency' => $payment->currency,
                'value' => (float) $payment->amount,
                'payment_type' => $payment->gateway,
                'items' => [page_context::item(get_course($event->courseid), (float) $payment->amount)],
            ]], $userid);
        }
    }
}
