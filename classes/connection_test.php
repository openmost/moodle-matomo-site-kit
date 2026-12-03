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

use core\output\notification;

/**
 * Checks that the settings lead to a Matomo that answers.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class connection_test {
    /**
     * Tests the saved settings.
     *
     * @return array String, type of notification and value for the string.
     */
    public static function run(): array {
        if (config::host() === '' || (!config::is_active() && !connection::can_report())) {
            return ['checkincomplete', notification::NOTIFY_WARNING, null];
        }
        \cache::make('local_matomositekit', 'failures')->purge();
        if (client_factory::is_blocked(config::host())) {
            return ['testblocked', notification::NOTIFY_ERROR, config::host()];
        }
        $script = in_array(config::method(), [config::METHOD_TAG_MANAGER, config::METHOD_CLASSIC], true);
        if ($script && !connection::serves_script()) {
            return ['testnoscript', notification::NOTIFY_ERROR, config::script_url()];
        }
        if (!connection::can_report()) {
            return ['testscript', notification::NOTIFY_SUCCESS, null];
        }
        $site = connection::call('SitesManager.getSiteFromId');
        if (!isset($site['name'])) {
            return ['testtoken', notification::NOTIFY_ERROR, null];
        }
        if (self::excludes_id((string) ($site['excluded_parameters'] ?? ''))) {
            return ['testexcluded', notification::NOTIFY_WARNING, null];
        }
        return ['testok', notification::NOTIFY_SUCCESS, s(html_entity_decode($site['name'], ENT_QUOTES))];
    }

    /**
     * Whether Matomo removes the parameter that tells Moodle pages apart.
     *
     * Some sites exclude it with the parameters that hold personal data.
     *
     * @param string $parameters Parameters excluded for this site.
     * @return bool
     */
    protected static function excludes_id(string $parameters): bool {
        $global = connection::call('SitesManager.getExcludedQueryParametersGlobal');
        $parameters .= ',' . (is_string($global['value'] ?? null) ? $global['value'] : '');
        return in_array('id', array_map('trim', explode(',', strtolower($parameters))), true);
    }
}
