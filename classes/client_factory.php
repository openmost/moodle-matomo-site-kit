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
 * Creates the HTTP client, tests replace it.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class client_factory {
    /**
     * Creates the HTTP client.
     *
     * Moodle blocks private networks by default. Only config.php can allow the
     * one of Matomo, because the host of the site may have forbidden it.
     *
     * @return \core\http_client
     */
    public function create(): \core\http_client {
        return new \core\http_client(['ignoresecurity' => self::allows_private_host()]);
    }

    /**
     * Whether Moodle refuses to call an address.
     *
     * Moodle also refuses the hosts without any IP address, but that is a mistake in the URL.
     *
     * @param string $url
     * @return bool
     */
    public static function is_blocked(string $url): bool {
        $host = trim((string) parse_url($url, PHP_URL_HOST), '[]');
        if (self::allows_private_host() || (!filter_var($host, FILTER_VALIDATE_IP) && !gethostbynamel($host))) {
            return false;
        }
        return (new \core\files\curl_security_helper())->url_is_blocked($url);
    }

    /**
     * Whether config.php allows a Matomo on a private network.
     *
     * @return bool
     */
    protected static function allows_private_host(): bool {
        global $CFG;
        return !empty($CFG->forced_plugin_settings['local_matomositekit']['allowprivatehost']);
    }
}
