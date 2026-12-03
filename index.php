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
 * Audience of the site, read from Matomo.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$days = optional_param('days', \local_matomositekit\report_builder::DEFAULT_PERIOD, PARAM_INT);
if (!in_array($days, \local_matomositekit\report_builder::PERIODS, true)) {
    $days = \local_matomositekit\report_builder::DEFAULT_PERIOD;
}

admin_externalpage_setup('local_matomositekit_report', '', ['days' => $days], '', ['pagelayout' => 'report']);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('sitereport', 'local_matomositekit'));
// Other pages must not wait for Matomo.
\core\session\manager::write_close();
echo $OUTPUT->render_from_template(
    'local_matomositekit/report',
    \local_matomositekit\report_page::context(
        $PAGE->url,
        $days,
        static fn(): ?array => \local_matomositekit\report_builder::site($days)
    )
);
echo $OUTPUT->footer();
