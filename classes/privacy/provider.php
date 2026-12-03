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

namespace local_matomositekit\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\writer;
use local_matomositekit\event_queue;

/**
 * Describes the personal data that the plugin sends to Matomo.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\user_preference_provider {
    #[\Override]
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('matomo', [
            'ip' => 'privacy:metadata:matomo:ip',
            'useragent' => 'privacy:metadata:matomo:useragent',
            'pages' => 'privacy:metadata:matomo:pages',
            'referrer' => 'privacy:metadata:matomo:referrer',
            'search' => 'privacy:metadata:matomo:search',
            'events' => 'privacy:metadata:matomo:events',
            'payments' => 'privacy:metadata:matomo:payments',
            'userid' => 'privacy:metadata:matomo:userid',
            'role' => 'privacy:metadata:matomo:role',
        ], 'privacy:metadata:matomo');
        $collection->add_user_preference(event_queue::PREFERENCE, 'privacy:metadata:preference');
        return $collection;
    }

    #[\Override]
    public static function export_user_preferences(int $userid) {
        $events = get_user_preferences(event_queue::PREFERENCE, null, $userid);
        if ($events !== null) {
            writer::export_user_preference(
                'local_matomositekit',
                event_queue::PREFERENCE,
                $events,
                get_string('privacy:metadata:preference', 'local_matomositekit')
            );
        }
    }
}
