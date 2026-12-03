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
 * What the two report pages have in common.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report_page {
    /**
     * Context of the report template.
     *
     * @param \moodle_url $url Address of the page.
     * @param int $days Chosen period.
     * @param callable $report Builds the report, null when Matomo does not answer.
     * @return array
     */
    public static function context(\moodle_url $url, int $days, callable $report): array {
        global $OUTPUT;

        if (!connection::can_report()) {
            return ['message' => $OUTPUT->notification(
                get_string('notconnected', 'local_matomositekit'),
                \core\output\notification::NOTIFY_INFO,
                false
            )];
        }

        $options = [];
        foreach (report_builder::PERIODS as $period) {
            $options[$period] = get_string('lastdays', 'local_matomositekit', $period);
        }
        $select = new \single_select($url, 'days', $options, $days, null);
        $select->set_label(get_string('period', 'local_matomositekit'));

        $context = [
            'period' => $OUTPUT->render($select),
            'matomourl' => has_capability('local/matomositekit:viewreport', \context_system::instance())
                ? report_builder::matomo_url($days)
                : null,
        ];
        $data = $report();
        if ($data === null) {
            $context['message'] = $OUTPUT->notification(
                get_string('unavailable', 'local_matomositekit'),
                \core\output\notification::NOTIFY_WARNING,
                false
            );
            return $context;
        }
        if (!empty($data['limited'])) {
            $context['message'] = $OUTPUT->notification(
                get_string('limited', 'local_matomositekit'),
                \core\output\notification::NOTIFY_INFO,
                false
            );
        }
        return $context + ['report' => $data];
    }
}
