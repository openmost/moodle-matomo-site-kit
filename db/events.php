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

/**
 * Event observers.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [];
foreach (
    [
        '\core\event\user_loggedin' => 'user_loggedin',
        '\core\event\user_loggedout' => 'user_loggedout',
        '\core\event\user_created' => 'user_created',
        '\core\event\user_enrolment_created' => 'user_enrolment_created',
        '\core\event\course_completed' => 'course_completed',
        '\core\event\course_module_completion_updated' => 'activity_completed',
        '\core\event\badge_awarded' => 'badge_awarded',
        '\mod_assign\event\assessable_submitted' => 'assignment_submitted',
        '\mod_quiz\event\attempt_started' => 'quiz_started',
        '\mod_quiz\event\attempt_submitted' => 'quiz_submitted',
        '\mod_feedback\event\response_submitted' => 'feedback_submitted',
        '\mod_forum\event\discussion_created' => 'forum_posted',
        '\mod_forum\event\post_created' => 'forum_posted',
        '\mod_resource\event\course_module_viewed' => 'resource_opened',
        '\mod_url\event\course_module_viewed' => 'resource_opened',
        '\core\event\course_created' => 'course_created',
        '\core\event\course_updated' => 'course_updated',
        '\core\event\tag_added' => 'item_tagged',
        '\core\event\tag_removed' => 'item_tagged',
        '\core\event\tag_updated' => 'labels_changed',
        '\core\event\tag_deleted' => 'labels_changed',
        '\core_customfield\event\field_updated' => 'labels_changed',
        '\core_customfield\event\field_deleted' => 'labels_changed',
    ] as $event => $method
) {
    $observers[] = [
        'eventname' => $event,
        'callback' => '\local_matomositekit\observer::' . $method,
    ];
}
