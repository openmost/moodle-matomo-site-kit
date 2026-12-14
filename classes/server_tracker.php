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
 * Sends tracking requests from the server, once the page is finished.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class server_tracker {
    /** @var string[] User agents of BotDetector in Matomo, which discards any other agent. */
    protected const CHATBOTS = [
        'ChatGPT-User',
        'MistralAI-User',
        'Gemini-Deep-Research',
        'Claude-User',
        'Perplexity-User',
        'Google-GeminiNotebook',
        'Google-NotebookLM',
    ];

    /**
     * Whether a user agent belongs to a known AI chatbot.
     *
     * @param string $useragent
     * @return bool
     */
    public static function is_chatbot(string $useragent): bool {
        foreach (self::CHATBOTS as $needle) {
            if (stripos($useragent, $needle) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether a person seems to ask for the page.
     *
     * Matomo knows many more bots, this only spares requests for the obvious
     * ones. Cubot is a brand of phones.
     *
     * @param string $useragent
     * @return bool
     */
    public static function is_visitor(string $useragent): bool {
        $purpose = ($_SERVER['HTTP_SEC_PURPOSE'] ?? '') . ($_SERVER['HTTP_PURPOSE'] ?? '');
        return $useragent !== ''
            && !preg_match(
                '/(?<!cu)bot|crawl|spider|slurp|curl|wget|python|java\/|monitor|googleagent|google-extended|devin\/|novaact/i',
                $useragent
            )
            && stripos($purpose, 'prefetch') === false;
    }

    /**
     * Requests of a page view and of the events that came before it.
     *
     * No visitor ID is sent, so Matomo recognises the visitor of the day from the
     * IP address and the browser, without any cookie.
     *
     * @param string $title Title of the page.
     * @param array $values Values of the page.
     * @param array[] $events
     * @param array|null $search Keyword and category of a search.
     * @param array|null $offer Paid course of the page.
     * @param int $status HTTP status of the page.
     * @return array[]
     */
    public static function visit_requests(
        string $title,
        array $values,
        array $events,
        ?array $search,
        ?array $offer,
        int $status
    ): array {
        global $CFG;

        $referrer = $_SERVER['HTTP_REFERER'] ?? '';
        if (str_starts_with($referrer, $CFG->wwwroot)) {
            // The previous page may have had a secret in its address.
            $referrer = strtok($referrer, '?');
        }
        $visitor = array_filter([
            'uid' => tracking_policy::user_id(),
            'urlref' => $referrer,
            'lang' => $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '',
            'cip' => getremoteaddr(''),
            'token_auth' => config::token(),
            // For the hybrid tracking of Matomo, the restricted data of the visit are kept.
            'consent' => tracking_policy::policy_consent() === true ? 1 : null,
        ]);
        $page = ['action_name' => $title] + self::dimensions($values);
        if ($search) {
            $page += ['search' => $search['keyword'], 'search_cat' => $search['category']];
        }
        if ($offer) {
            $page += [
                '_pks' => $offer['item']['item_id'],
                '_pkn' => $offer['item']['item_name'],
                '_pkc' => $offer['item']['item_category'],
                '_pkp' => $offer['item']['price'],
            ];
        }
        $error = ($status === 403 || $status === 404) && config::get('errorpages');
        if ($error) {
            // The title Matomo recommends, to list the errors and their links.
            $page['action_name'] = $status . '/URL = ' . rawurlencode($_SERVER['REQUEST_URI'] ?? '')
                . '/From = ' . rawurlencode($referrer);
        }
        $requests = [$page + $visitor];
        if ($error) {
            $requests[] = ['ca' => 1, 'e_c' => 'Error', 'e_a' => "Error $status", 'e_n' => "error_$status"] + $visitor;
        }
        foreach ($events as $event) {
            $requests[] = self::event_parameters($event) + $visitor;
        }
        return $requests;
    }

    /**
     * Request of a page read by an AI chatbot, for Matomo 5.7 and later.
     *
     * Chatbots do not run JavaScript, so no tracking code can see them. Matomo
     * stores these requests in its AI chatbot reports and creates no visit.
     *
     * @param string $title
     * @param int $status
     * @return array
     */
    public static function chatbot_request(string $title, int $status): array {
        $start = $_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true);
        return [
            'recMode' => 1,
            'source' => 'Moodle',
            'action_name' => $title,
            'http_status' => $status,
            'pf_srv' => (int) round((microtime(true) - $start) * 1000),
        ];
    }

    /**
     * Sends requests when the page is finished. With PHP-FPM, nobody waits for Matomo.
     *
     * @param array[] $requests
     */
    public static function defer(array $requests): void {
        global $FULLME;

        // The address of the browser, with its parameters.
        $url = (string) $FULLME;
        $useragent = \core_useragent::get_user_agent_string() ?: '';
        \core_shutdown_manager::register_function(static function () use ($requests, $url, $useragent): void {
            \core\session\manager::write_close();
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            connection::track(array_map(static fn(array $request): array => $request + ['url' => $url], $requests), $useragent);
        });
    }

    /**
     * Parameters of an event.
     *
     * @param array $event
     * @return array
     */
    protected static function event_parameters(array $event): array {
        if ($event['event'] === 'purchase') {
            $order = $event['ecommerce'];
            return [
                'idgoal' => 0,
                'ec_id' => $order['transaction_id'],
                'revenue' => $order['value'],
                'ec_items' => json_encode(array_map(static fn(array $item): array => [
                    $item['item_id'],
                    $item['item_name'],
                    $item['item_category'],
                    $item['price'],
                    $item['quantity'],
                ], $order['items'])),
            ];
        }
        [$category, $action] = event_queue::DEFINITIONS[$event['event']];
        return ['ca' => 1, 'e_c' => $category, 'e_a' => $action, 'e_n' => $event['event']] + self::dimensions($event);
    }

    /**
     * Parameters of the custom dimensions.
     *
     * @param array $values
     * @return array
     */
    protected static function dimensions(array $values): array {
        $parameters = [];
        foreach (config::dimensions() as $key => $id) {
            if (isset($values[$key])) {
                $parameters['dimension' . $id] = (string) $values[$key];
            }
        }
        return $parameters;
    }
}
