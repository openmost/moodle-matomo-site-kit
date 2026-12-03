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

use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Talks to Matomo from the server.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class connection {
    /**
     * Whether the reports can be read.
     *
     * @return bool
     */
    public static function can_report(): bool {
        return config::host() !== '' && config::site_id() > 0 && config::token() !== '';
    }

    /**
     * Sends what happened on one page to the tracker, in one call.
     *
     * Moodle waits for a minute when Matomo does not answer.
     *
     * @param array[] $requests
     * @param string $useragent Browser of the visitor.
     * @return bool
     */
    public static function track(array $requests, string $useragent): bool {
        $failures = \cache::make('local_matomositekit', 'failures');
        if ($failures->get('tracker')) {
            return false;
        }
        $requests = array_map(static fn(array $request): array => $request + [
            'idsite' => config::site_id(),
            'rec' => 1,
            'apiv' => 1,
            'send_image' => 0,
        ], $requests);
        $body = count($requests) === 1 ? ['form_params' => reset($requests)] : ['json' => [
            'requests' => array_map(static fn(array $request): string => '?' . http_build_query($request, '', '&'), $requests),
            'token_auth' => config::token(),
            'send_image' => 0,
        ]];
        try {
            self::client()->request('POST', config::tracker_url(), $body + [
                'timeout' => 2,
                'connect_timeout' => 1,
                'allow_redirects' => false,
                'headers' => ['User-Agent' => $useragent],
            ]);
            return true;
        } catch (GuzzleException | \moodle_exception $e) {
            // Matomo may refuse one request, and accept the next one.
            if (!$e instanceof ClientException) {
                $failures->set('tracker', 1);
            }
            self::log('matomo.php', $e->getMessage());
            return false;
        }
    }

    /**
     * Reads several reports in one request, and keeps them for ten minutes.
     *
     * @param array[] $requests API method and parameters of each report, keyed by a name.
     * @return array[] The reports that Matomo could build, under the same names.
     */
    public static function reports(array $requests): array {
        $urls = [];
        foreach (array_values($requests) as [$method, $parameters]) {
            $urls[] = http_build_query(['method' => $method, 'idSite' => config::site_id()] + $parameters, '', '&');
        }
        $language = explode('_', current_language())[0];
        // Another token may have access to other sites.
        $key = sha1(json_encode([config::host(), config::token(), $language, $urls]));
        $cache = \cache::make('local_matomositekit', 'reports');
        $reports = $cache->get($key);
        if (is_array($reports)) {
            return $reports;
        }
        $failures = \cache::make('local_matomositekit', 'failures');
        if ($failures->get($key)) {
            return [];
        }

        $answers = self::call('API.getBulkRequest', ['urls' => $urls, 'language' => $language]) ?? [];
        $reports = [];
        foreach (array_keys($requests) as $index => $name) {
            $answer = $answers[$index] ?? null;
            // A report may be refused alone, when its plugin is off for example.
            if (is_array($answer) && ($answer['result'] ?? null) !== 'error') {
                $reports[$name] = $answer;
            } else if (is_array($answer)) {
                self::log($requests[$name][0], (string) ($answer['message'] ?? ''));
            }
        }
        if ($reports) {
            $cache->set($key, $reports);
        } else {
            $failures->set($key, 1);
        }
        return $reports;
    }

    /**
     * Calls a method of the Matomo API.
     *
     * @param string $method Such as "VisitsSummary.get".
     * @param array $parameters The site ID is added.
     * @return array|null Null when Matomo could not answer.
     */
    public static function call(string $method, array $parameters = []): ?array {
        $failures = \cache::make('local_matomositekit', 'failures');
        if ($failures->get('api')) {
            return null;
        }
        try {
            $response = self::client()->request('POST', config::host() . '/index.php', [
                // Matomo may have to build the reports first.
                'timeout' => 30,
                'connect_timeout' => 3,
                // A redirect would send the token to another address.
                'allow_redirects' => false,
                // Matomo refuses a token sent in the URL.
                'form_params' => [
                    'module' => 'API',
                    'format' => 'JSON',
                    'method' => $method,
                    'token_auth' => config::token(),
                ] + $parameters + ['idSite' => config::site_id()],
            ]);
            $data = json_decode((string) $response->getBody(), true);
        } catch (GuzzleException | \moodle_exception $e) {
            if (!$e instanceof ClientException) {
                $failures->set('api', 1);
            }
            self::log($method, $e->getMessage());
            return null;
        }
        if (!is_array($data) || ($data['result'] ?? null) === 'error') {
            self::log($method, is_array($data) ? (string) ($data['message'] ?? '') : 'the answer is not JSON');
            return null;
        }
        return $data;
    }

    /**
     * Whether matomo.js or the container is served.
     *
     * @return bool
     */
    public static function serves_script(): bool {
        try {
            $response = self::client()->request('GET', config::script_url(), [
                'timeout' => 5,
                'connect_timeout' => 3,
                'allow_redirects' => false,
            ]);
            return stripos((string) $response->getBody(), 'matomo') !== false;
        } catch (GuzzleException | \moodle_exception $e) {
            return false;
        }
    }

    /**
     * HTTP client.
     *
     * @return \core\http_client
     */
    protected static function client(): \core\http_client {
        return \core\di::get(client_factory::class)->create();
    }

    /**
     * Writes a failure in the PHP log, without the token.
     *
     * @param string $method
     * @param string $message
     */
    protected static function log(string $method, string $message): void {
        $token = config::token();
        $message = $token === '' ? $message : str_replace($token, '***', $message);
        if (!PHPUNIT_TEST) {
            // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
            error_log("local_matomositekit: $method could not be called in Matomo: $message");
        }
    }
}
