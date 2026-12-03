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
 * Reads the settings of the plugin.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class config {
    /** @var string Matomo Tag Manager container. */
    public const METHOD_TAG_MANAGER = 'tagmanager';

    /** @var string Classic JavaScript tracking code. */
    public const METHOD_CLASSIC = 'classic';

    /** @var string Requests sent by PHP. */
    public const METHOD_SERVER = 'server';

    /** @var string No tracking. */
    public const METHOD_DISABLED = 'disabled';

    /**
     * Reads one setting.
     *
     * @param string $name
     * @return string
     */
    public static function get(string $name): string {
        return (string) get_config('local_matomositekit', $name);
    }

    /**
     * Address of Matomo, without a slash at the end.
     *
     * @return string
     */
    public static function host(): string {
        return self::normalise_host(self::get('host'));
    }

    /**
     * ID of the site in Matomo.
     *
     * @return int
     */
    public static function site_id(): int {
        return (int) self::get('siteid');
    }

    /**
     * ID of the Tag Manager container.
     *
     * @return string
     */
    public static function container_id(): string {
        return self::get('containerid');
    }

    /**
     * Tracking method.
     *
     * @return string
     */
    public static function method(): string {
        return self::get('method') ?: self::METHOD_TAG_MANAGER;
    }

    /**
     * Whether the chosen method is this one.
     *
     * @param string $method
     * @return bool
     */
    public static function uses(string $method): bool {
        return self::method() === $method;
    }

    /**
     * Whether the settings are enough to track.
     *
     * @return bool
     */
    public static function is_active(): bool {
        return self::host() !== '' && match (self::method()) {
            self::METHOD_TAG_MANAGER => self::container_id() !== '',
            self::METHOD_CLASSIC => self::site_id() > 0,
            self::METHOD_SERVER => self::site_id() > 0 && self::token() !== '',
            default => false,
        };
    }

    /**
     * Auth token, which the site may also force in config.php.
     *
     * @return string
     */
    public static function token(): string {
        $token = self::get('token');
        if (!str_starts_with($token, \core\encryption::METHOD_SODIUM . ':')) {
            return $token;
        }
        try {
            return \core\encryption::decrypt($token);
        } catch (\moodle_exception $e) {
            // The key of another site, after its database has been copied.
            return '';
        }
    }

    /**
     * Name of the dataLayer.
     *
     * @return string
     */
    public static function data_layer(): string {
        return self::get('datalayer') === 'dataLayer' ? 'dataLayer' : '_mtm';
    }

    /**
     * Environment of the site, set in config.php.
     *
     * Moodle does not know it. Without this setting, only the addresses that
     * never exist on the Internet are recognised, the others are not guessed.
     *
     * @return string
     */
    public static function environment(): string {
        global $CFG;

        if ($environment = self::get('environment')) {
            return $environment;
        }
        $host = (string) parse_url($CFG->wwwroot, PHP_URL_HOST);
        $local = '/(^|\.)(localhost|test|ddev\.site|lndo\.site)$|^127\.|^\[::1\]$/i';
        return preg_match($local, $host) ? 'local' : 'production';
    }

    /**
     * IDs of the custom dimensions in Matomo, keyed by page value.
     *
     * @return int[]
     */
    public static function dimensions(): array {
        $dimensions = json_decode(self::get('dimensions'), true);
        return is_array($dimensions) ? array_filter(array_map('intval', $dimensions)) : [];
    }

    /**
     * Address of the tracker endpoint.
     *
     * @return string
     */
    public static function tracker_url(): string {
        return self::host() . '/matomo.php';
    }

    /**
     * Address of the container or of matomo.js.
     *
     * @return string
     */
    public static function script_url(): string {
        $container = self::uses(self::METHOD_TAG_MANAGER) ? self::container_id() : null;
        $cloud = preg_match('#^https://([a-z0-9-]+\.(?:matomo|innocraft)\.cloud)$#i', self::host(), $matches) === 1;
        $base = $cloud ? 'https://cdn.matomo.cloud/' . $matches[1] : self::host();
        if ($container === null) {
            return $base . '/matomo.js';
        }
        return $base . ($cloud ? '/container_' : '/js/container_') . $container . '.js';
    }

    /**
     * Cleans an address, whatever part of the Matomo tracking code was pasted.
     *
     * @param string $value
     * @return string
     */
    public static function normalise_host(string $value): string {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $value)) {
            $value = 'https://' . ltrim($value, '/');
        }
        $value = preg_replace('/[?\#].*$/', '', $value);
        // The network of Matomo Cloud has the domain of the account in its path, sometimes a custom one.
        $network = '#^https?://cdn\.(?:matomo|innocraft)\.cloud/([a-z0-9-]+(?:\.[a-z0-9-]+)+)(?:/.*)?$#i';
        $value = preg_replace($network, 'https://$1', $value);
        // Matomo Cloud is always the root of its domain, over HTTPS.
        $value = preg_replace('#^https?://([a-z0-9-]+\.(?:matomo|innocraft)\.cloud)(?:[/:].*)?$#i', 'https://$1', $value);
        $value = preg_replace('#/(index\.php|matomo\.php|matomo\.js|piwik\.php|piwik\.js|js/container_[^/]*)$#i', '', $value);
        return rtrim($value, '/');
    }

    /**
     * Cleans a container ID, which may be pasted with its address.
     *
     * @param string $value
     * @return string
     */
    public static function normalise_container_id(string $value): string {
        return preg_match('/container_([A-Za-z0-9_]+)\.js/', $value, $matches) ? $matches[1] : trim($value);
    }
}
