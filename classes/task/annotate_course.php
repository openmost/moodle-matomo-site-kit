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

namespace local_matomositekit\task;

use local_matomositekit\connection;

/**
 * Adds a note to the Matomo graphs when a course is published.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class annotate_course extends \core\task\adhoc_task {
    /**
     * Plans the note of a course.
     *
     * @param int $courseid
     */
    public static function queue(int $courseid): void {
        $task = new self();
        $task->set_custom_data(['courseid' => $courseid, 'date' => date('Y-m-d')]);
        \core\task\manager::queue_adhoc_task($task, true);
    }

    #[\Override]
    public function get_name(): string {
        return get_string('annotatecourse', 'local_matomositekit');
    }

    #[\Override]
    public function execute(): void {
        global $DB;

        $data = $this->get_custom_data();
        $course = $DB->get_record('course', ['id' => $data->courseid], 'id, fullname, visible');
        // The course may have been hidden again, or the settings changed.
        if (!$course || !$course->visible || !connection::can_report()) {
            return;
        }
        $name = format_string($course->fullname, true, [
            'context' => \context_course::instance($course->id),
            'escape' => false,
        ]);
        $answer = connection::call('Annotations.add', [
            'date' => $data->date,
            'note' => get_string('annotation', 'local_matomositekit', $name),
        ]);
        if ($answer === null) {
            throw new \moodle_exception('unavailable', 'local_matomositekit');
        }
    }
}
