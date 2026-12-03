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

namespace local_matomositekit\check;

use core\check\check;
use core\check\result;
use local_matomositekit\config;
use local_matomositekit\legacy_importer;

/**
 * Tells in the system status whether Matomo is connected.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tracking extends check {
    #[\Override]
    public function get_name(): string {
        return get_string('pluginname', 'local_matomositekit');
    }

    #[\Override]
    public function get_action_link(): ?\action_link {
        return new \action_link(
            new \moodle_url('/admin/settings.php', ['section' => 'local_matomositekit']),
            get_string('settings')
        );
    }

    #[\Override]
    public function get_result(): result {
        if (config::uses(config::METHOD_DISABLED)) {
            return new result(result::NA, get_string('checkdisabled', 'local_matomositekit'));
        }
        if (!config::is_active()) {
            return new result(result::WARNING, get_string('checkincomplete', 'local_matomositekit'));
        }
        if (\core\component::get_component_directory('tool_webanalytics') && legacy_importer::matomo_records()) {
            return new result(result::WARNING, get_string('checkduplicate', 'local_matomositekit'));
        }
        $method = get_string('method_' . config::method(), 'local_matomositekit');
        return new result(result::OK, get_string('checkok', 'local_matomositekit', $method));
    }
}
