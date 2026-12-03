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
 * Reads the settings of the Web Analytics plugin (tool_webanalytics).
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class legacy_importer {
    /**
     * Copies the address and the site ID, when nothing is set yet.
     *
     * Tracking stays off until a container is chosen, so no visit is counted twice.
     */
    public static function import(): void {
        $record = self::matomo_records()[0] ?? null;
        $address = trim((string) ($record['siteurl'] ?? ''));
        if ($address === '' || config::host() !== '') {
            return;
        }
        set_config('host', config::normalise_host($address), 'local_matomositekit');
        set_config('siteid', (int) ($record['siteid'] ?? 0), 'local_matomositekit');
    }

    /**
     * Settings of the Matomo trackers that the other plugin has enabled.
     *
     * @return array[]
     */
    public static function matomo_records(): array {
        global $CFG;

        // The other plugin stores objects in an array, which unserialize_array() refuses.
        // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative, moodle.PHP.ForbiddenFunctions.Found
        $records = @unserialize($CFG->tool_webanalytics_records ?? '', ['allowed_classes' => [\stdClass::class]]);
        $found = [];
        foreach (is_array($records) ? $records : [] as $record) {
            $record = (array) $record;
            if (($record['type'] ?? '') === 'matomo' && !empty($record['enabled'])) {
                $settings = $record['settings'] ?? [];
                $found[] = is_string($settings)
                    ? (array) unserialize_array($settings)
                    : (array) $settings;
            }
        }
        return $found;
    }
}
