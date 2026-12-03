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

use core\hook\output\before_standard_footer_html_generation;
use core\hook\output\before_standard_head_html_generation;

/**
 * Adds the tracking to the pages.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Adds the tracking code to the head of the page.
     *
     * @param before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation(before_standard_head_html_generation $hook): void {
        global $PAGE;

        if (during_initial_install()) {
            return;
        }
        try {
            $hook->add_html(self::track($PAGE));
        } catch (\Throwable $e) {
            // A page is worth more than its statistics.
            debugging('Matomo Site Kit: ' . $e->getMessage(), DEBUG_DEVELOPER, $e->getTrace());
        }
    }

    /**
     * Adds the link to the privacy choices to the footer of the page.
     *
     * @param before_standard_footer_html_generation $hook
     */
    public static function before_standard_footer_html_generation(before_standard_footer_html_generation $hook): void {
        if (during_initial_install() || !config::is_active() || !config::get('optoutlink')) {
            return;
        }
        $link = \html_writer::link(
            new \moodle_url('/local/matomositekit/optout.php'),
            get_string('optout', 'local_matomositekit')
        );
        $hook->add_html(\html_writer::div($link));
    }

    /**
     * Tracks a page.
     *
     * @param \moodle_page $page
     * @return string HTML for the head.
     */
    public static function track(\moodle_page $page): string {
        global $SCRIPT;

        if (!config::is_active()) {
            return '';
        }
        $path = self::path($page);
        $status = self::status($path);
        // Someone who builds a course is not its audience.
        if (
            !tracking_policy::is_page_trackable($page->pagelayout, $path, $_GET)
            // Moodle gives the address of the home page to its error pages.
            || !tracking_policy::is_page_trackable($page->pagelayout, (string) $SCRIPT, $_GET)
            || $page->user_is_editing()
            || \core\session\manager::is_loggedinas()
        ) {
            return '';
        }

        $useragent = \core_useragent::get_user_agent_string() ?: '';
        if (server_tracker::is_chatbot($useragent)) {
            // Some people browse with an assistant that has this name.
            $anonymous = (!isloggedin() || isguestuser()) && !tracking_policy::has_opted_out();
            if ($anonymous && config::get('aichatbots') && config::site_id() > 0) {
                server_tracker::defer([server_tracker::chatbot_request($page->title, $status)]);
            }
            return '';
        }

        $events = event_queue::pop();
        if (!tracking_policy::is_user_trackable($page->context)) {
            return '';
        }
        // The page of a resource speaks for itself.
        $events = array_values(array_filter($events, static fn(array $event): bool => $event['event'] !== 'open_resource'
            || !$page->cm || ($event['activity_id'] ?? 0) != $page->cm->id));

        $values = page_context::build($page, $status);
        $search = config::get('sitesearch') ? page_context::search($path) : null;
        $offer = config::get('ecommerce') ? page_context::offer($page) : null;

        if (config::uses(config::METHOD_SERVER)) {
            if (server_tracker::is_visitor($useragent) && !tracking_policy::objects_to_server_tracking()) {
                server_tracker::defer(
                    server_tracker::visit_requests($page->title, $values, $events, $search, $offer, $status)
                );
            }
            return '';
        }

        $js = config::uses(config::METHOD_TAG_MANAGER)
            ? self::tag_manager($values, $events, $search, $offer, $status)
            : snippet::classic($values, $events, $search, $offer, $status);
        $origin = preg_replace('#^(https?://[^/]+).*$#i', '$1', config::script_url());
        return \html_writer::empty_tag('link', ['rel' => 'preconnect', 'href' => $origin])
            . \html_writer::tag('script', $js) . "\n";
    }

    /**
     * Code of the Tag Manager method.
     *
     * @param array $values
     * @param array[] $events
     * @param array|null $search
     * @param array|null $offer
     * @param int $status
     * @return string
     */
    protected static function tag_manager(array $values, array $events, ?array $search, ?array $offer, int $status): string {
        $pushes = [
            [
                'matomo' => array_filter([
                    'host' => config::host(),
                    'site_id' => config::site_id(),
                    'container_id' => config::container_id(),
                ]),
                'moodle' => ['environment' => config::environment()],
            ],
            $values + array_filter(['user_id' => tracking_policy::user_id()]),
        ];

        $first = [];
        $consent = tracking_policy::policy_consent();
        if ($consent !== null) {
            $first[] = ['event' => $consent ? 'cmp_consent_granted' : 'cmp_consent_denied'];
        }
        if ($offer) {
            $first[] = ['event' => 'view_item', 'ecommerce' => [
                'currency' => $offer['currency'],
                'value' => $offer['item']['price'],
                'items' => [$offer['item']],
            ]];
        }
        if (($status === 403 || $status === 404) && config::get('errorpages')) {
            $first[] = ['event' => "error_$status"];
        }
        $first = array_map(
            static fn(array $event): array => ['event' => $event['event'], 'event_id' => event_queue::ulid()] + $event,
            $first
        );
        return snippet::tag_manager($pushes, array_merge($first, $events), $search);
    }

    /**
     * HTTP status of the page.
     *
     * Moodle only sends the status of its error page once the page is built.
     *
     * @param string $path
     * @return int
     */
    protected static function status(string $path): int {
        if (preg_match('#^/error(/|$)#', $path)) {
            return optional_param('code', 404, PARAM_INT);
        }
        return (int) http_response_code() ?: 200;
    }

    /**
     * Path of the page in Moodle, such as "/course/view.php".
     *
     * @param \moodle_page $page
     * @return string
     */
    protected static function path(\moodle_page $page): string {
        global $CFG, $SCRIPT;

        if ($page->has_set_url()) {
            $base = (string) parse_url($CFG->wwwroot, PHP_URL_PATH);
            return substr((string) parse_url($page->url->out_omit_querystring(), PHP_URL_PATH), strlen($base));
        }
        return (string) $SCRIPT;
    }
}
