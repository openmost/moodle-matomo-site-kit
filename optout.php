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
 * Lets visitors object to the audience measurement.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- Visitors who are not logged in have the same right.
require_once(__DIR__ . '/../../config.php');

$title = get_string('optout', 'local_matomositekit');
$PAGE->set_context(context_system::instance());
$PAGE->set_url('/local/matomositekit/optout.php');
$PAGE->set_pagelayout('standard');
$PAGE->set_title($title);
$PAGE->set_heading($title);

echo $OUTPUT->header();
if (\local_matomositekit\config::is_active()) {
    // The form of Matomo keeps the choice in a cookie of this site.
    $script = new moodle_url(\local_matomositekit\config::host() . '/index.php', [
        'module' => 'CoreAdminHome',
        'action' => 'optOutJS',
        'divId' => 'matomo-opt-out',
        'language' => explode('_', current_language())[0],
        'showIntro' => 1,
        // Seconds to wait for a tracker, server-side tracking has none.
        'useCookiesTimeout' => 1,
    ]);
    $PAGE->requires->js_call_amd('local_matomositekit/optout', 'init', [$script->out(false)]);
    echo $OUTPUT->render_from_template('local_matomositekit/optout', []);
} else {
    echo $OUTPUT->notification(get_string('checkdisabled', 'local_matomositekit'), 'info', false);
}
echo $OUTPUT->footer();
