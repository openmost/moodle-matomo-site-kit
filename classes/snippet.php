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
 * Writes the JavaScript of the page.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class snippet {
    /**
     * Tag Manager: the dataLayer first, then the container.
     *
     * @param array[] $pushes Objects to push before the container starts.
     * @param array[] $events Events to push once it has started.
     * @param array|null $search Keyword and category of a search.
     * @return string
     */
    public static function tag_manager(array $pushes, array $events, ?array $search): string {
        $name = config::data_layer();
        $js = "window.$name=window.$name||[];";
        foreach ($pushes as $push) {
            $js .= "window.$name.push(" . self::encode($push) . ');';
        }
        $js .= "var _mtm=window._mtm=window._mtm||[];"
            . "_mtm.push({'mtm.startTime':(new Date().getTime()),'event':'mtm.Start'});"
            . self::loader(config::script_url())
            . self::once($name, array_map(static function (array $event): array {
                unset($event['time']);
                return [$event['event_id'], [$event]];
            }, $events));
        if ($search) {
            $js .= self::search_when_ready(['trackSiteSearch', $search['keyword'], $search['category'], false]);
        }
        return $js . self::contact_links($name);
    }

    /**
     * Classic tracking code.
     *
     * @param array $values Values of the page.
     * @param array[] $events Events to send after the page view.
     * @param array|null $search Keyword and category of a search, which replaces the page view.
     * @param array|null $offer Paid course of the page.
     * @param int $status HTTP status of the page.
     * @return string
     */
    public static function classic(array $values, array $events, ?array $search, ?array $offer, int $status): string {
        $commands = self::consent_commands();
        $commands[] = ['setTrackerUrl', config::tracker_url()];
        $commands[] = ['setSiteId', (string) config::site_id()];
        if (config::get('donottrack')) {
            $commands[] = ['setDoNotTrack', true];
        }
        if ($domains = preg_split('/[\s,]+/', config::get('domains'), -1, PREG_SPLIT_NO_EMPTY)) {
            $commands[] = ['setDomains', $domains];
            $commands[] = ['enableCrossDomainLinking'];
        }
        if ($heartbeat = (int) config::get('heartbeat')) {
            $commands[] = ['enableHeartBeatTimer', $heartbeat];
        }
        if ($userid = tracking_policy::user_id()) {
            $commands[] = ['setUserId', $userid];
        }
        foreach (config::dimensions() as $key => $id) {
            if (isset($values[$key])) {
                $commands[] = ['setCustomDimension', $id, (string) $values[$key]];
            }
        }
        if ($offer) {
            $item = $offer['item'];
            $commands[] = ['setEcommerceView', $item['item_id'], $item['item_name'], $item['item_category'], $item['price']];
        }
        $js = 'var _paq=window._paq=window._paq||[];' . self::commands($commands);

        $commands = [$search ? ['trackSiteSearch', $search['keyword'], $search['category'], false] : ['trackPageView']];
        if (($status === 403 || $status === 404) && config::get('errorpages')) {
            // The title Matomo recommends, to list the errors and their links.
            $js .= "_paq.push(['setDocumentTitle','$status/URL = '+encodeURIComponent(location.pathname+location.search)"
                . "+'/From = '+encodeURIComponent(document.referrer.split('?')[0])]);";
            $commands[] = ['trackEvent', 'Error', "Error $status", "error_$status"];
        }
        $commands[] = ['enableLinkTracking'];

        $events = array_map(
            static fn(array $event): array => [$event['event_id'], self::event_commands($event)],
            $events
        );
        return $js
            . self::commands($commands)
            . self::once('_paq', $events)
            . self::loader(config::script_url())
            . self::contact_links('_paq');
    }

    /**
     * Commands of the consent mode.
     *
     * @return array[]
     */
    protected static function consent_commands(): array {
        $mode = config::get('consentmode');
        $policy = tracking_policy::requires_policy();
        if ($policy && !in_array($mode, ['requirecookieconsent', 'hybrid'], true)) {
            $mode = 'requireconsent';
        }
        // Giving the consent would erase the choice made in the opt-out form.
        $granted = $policy && !tracking_policy::has_opted_out() && tracking_policy::policy_consent() === true;
        return match ($mode) {
            'requireconsent' => array_merge([['requireConsent']], $granted ? [['setConsentGiven']] : []),
            'requirecookieconsent' => array_merge([['requireCookieConsent']], $granted ? [['setCookieConsentGiven']] : []),
            'disablecookies' => [['disableCookies']],
            // Visitors are measured under the CNIL exemption, consent unlocks the restricted data.
            'hybrid' => array_merge([['requireConsentForRestrictedData']], $granted ? [['setConsentGiven']] : []),
            default => [],
        };
    }

    /**
     * Commands of an event.
     *
     * @param array $event
     * @return array[]
     */
    protected static function event_commands(array $event): array {
        if ($event['event'] === 'purchase') {
            $order = $event['ecommerce'];
            $commands = [];
            foreach ($order['items'] as $item) {
                $commands[] = [
                    'addEcommerceItem',
                    $item['item_id'],
                    $item['item_name'],
                    $item['item_category'],
                    $item['price'],
                    $item['quantity'],
                ];
            }
            $commands[] = ['trackEcommerceOrder', $order['transaction_id'], $order['value']];
            return $commands;
        }
        [$category, $action] = event_queue::DEFINITIONS[$event['event']];
        $command = ['trackEvent', $category, $action, $event['event']];
        // The event may be about another course than the page.
        $dimensions = [];
        foreach (config::dimensions() as $key => $id) {
            if (isset($event[$key])) {
                $dimensions['dimension' . $id] = (string) $event[$key];
            }
        }
        return [$dimensions ? array_merge($command, [false, $dimensions]) : $command];
    }

    /**
     * Pushes events once, even if the browser shows the same page again.
     *
     * @param string $queue
     * @param array[] $events ID of each event and what to push.
     * @return string
     */
    protected static function once(string $queue, array $events): string {
        if (!$events) {
            return '';
        }
        return '(function(q,l){l.forEach(function(e){var k="matomositekit_"+e[0];'
            . 'try{if(sessionStorage.getItem(k)){return;}sessionStorage.setItem(k,"1");}catch(x){}'
            . 'e[1].forEach(function(p){q.push(p);});});})(window.' . $queue . ',' . self::encode($events) . ');';
    }

    /**
     * Sends a search with the tracker of the container.
     *
     * A command pushed before the container has created its tracker would start
     * another one, without address nor site, and the search would be lost.
     *
     * @param array $command
     * @return string
     */
    protected static function search_when_ready(array $command): string {
        return '(function(w,c){function t(){w._paq=w._paq||[];w._paq.push(c);}'
            . 'function r(){if(w.Matomo.getAsyncTrackers().length){t();return;}var d=false;'
            . 'w.Matomo.on("TrackerAdded",function(){if(!d){d=true;setTimeout(t);}});}'
            . 'if(w.Matomo&&w.Matomo.getAsyncTrackers){r();}else{'
            . 'w.matomoPluginAsyncInit=w.matomoPluginAsyncInit||[];w.matomoPluginAsyncInit.push(r);}})'
            . '(window,' . self::encode($command) . ');';
    }

    /**
     * Follows the clicks on email and phone links, without their address.
     *
     * @param string $queue
     * @return string
     */
    protected static function contact_links(string $queue): string {
        if (!config::get('contactlinks')) {
            return '';
        }
        $push = $queue === '_paq' ? '["trackEvent","Contact",m?"Click email":"Click phone",n]' : '{event:n}';
        return 'document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href]"),'
            . 'h=a?a.getAttribute("href"):"";if(!/^(mailto|tel):/i.test(h)){return;}'
            . 'var m=/^mailto:/i.test(h),n=m?"click_email":"click_phone";'
            . "window.$queue.push($push);});";
    }

    /**
     * Writes commands of the Matomo tracker.
     *
     * @param array[] $commands
     * @return string
     */
    protected static function commands(array $commands): string {
        return implode('', array_map(static fn(array $command): string => '_paq.push(' . self::encode($command) . ');', $commands));
    }

    /**
     * Loads a script without blocking the page.
     *
     * @param string $url
     * @return string
     */
    protected static function loader(string $url): string {
        return "(function(d){var g=d.createElement('script'),s=d.getElementsByTagName('script')[0];g.async=true;g.src="
            . self::encode($url) . ';s.parentNode.insertBefore(g,s);})(document);';
    }

    /**
     * Encodes a value, which cannot close the script element.
     *
     * @param mixed $value
     * @return string
     */
    protected static function encode(mixed $value): string {
        $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR;
        return json_encode($value, $flags);
    }
}
