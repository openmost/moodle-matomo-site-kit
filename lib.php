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
 * Callbacks that Moodle calls by their name.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds the Matomo report to the reports of a course.
 *
 * @param navigation_node $navigation
 * @param stdClass $course
 * @param context_course $context
 */
function local_matomositekit_extend_navigation_course(
    navigation_node $navigation,
    stdClass $course,
    context_course $context
): void {
    if (
        $course->id == SITEID
        || !\local_matomositekit\connection::can_report()
        || !has_capability('local/matomositekit:viewcoursereport', $context)
    ) {
        return;
    }
    $parent = $navigation->get('coursereports') ?: $navigation;
    $parent->add(
        get_string('coursereport', 'local_matomositekit'),
        new moodle_url('/local/matomositekit/course.php', ['id' => $course->id]),
        navigation_node::TYPE_SETTING,
        null,
        'local_matomositekit',
        new pix_icon('i/report', '')
    );
}

/**
 * Adds the privacy choices to the profile of the user.
 *
 * @param \core_user\output\myprofile\tree $tree
 * @param stdClass $user
 * @param bool $iscurrentuser
 * @param stdClass|null $course
 */
function local_matomositekit_myprofile_navigation(
    \core_user\output\myprofile\tree $tree,
    $user,
    $iscurrentuser,
    $course
): void {
    if (!$iscurrentuser || !\local_matomositekit\config::is_active()) {
        return;
    }
    if (!array_key_exists('privacyandpolicies', $tree->__get('categories'))) {
        $tree->add_category(new \core_user\output\myprofile\category(
            'privacyandpolicies',
            get_string('privacyandpolicies', 'admin'),
            'contact'
        ));
    }
    $tree->add_node(new \core_user\output\myprofile\node(
        'privacyandpolicies',
        'local_matomositekit',
        get_string('optout', 'local_matomositekit'),
        null,
        new moodle_url('/local/matomositekit/optout.php')
    ));
}

/**
 * Adds the connection to the system status.
 *
 * @return \core\check\check[]
 */
function local_matomositekit_status_checks(): array {
    return [new \local_matomositekit\check\tracking()];
}
