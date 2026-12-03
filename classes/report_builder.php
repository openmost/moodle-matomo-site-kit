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

use core\chart_bar;
use core\chart_line;
use core\chart_pie;
use core\chart_series;

/**
 * Turns Matomo reports into the context of a template.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report_builder {
    /** @var int[] Lengths of the periods users can choose. */
    public const PERIODS = [7, 14, 28, 90];

    /** @var int Period shown first. */
    public const DEFAULT_PERIOD = 28;

    /** @var int Rows of the tables. */
    protected const ROWS = 10;

    /**
     * Audience of the whole site.
     *
     * @param int $days
     * @return array|null Null when Matomo does not answer.
     */
    public static function site(int $days): ?array {
        $period = self::period($days);
        $columns = ['showColumns' => 'nb_visits,nb_pageviews,bounce_rate,avg_time_on_site'];
        $top = ['filter_limit' => self::ROWS, 'filter_sort_order' => 'desc'];
        $requests = [
            'total' => ['API.get', $period + $columns],
            'previous' => ['API.get', self::period($days, 1) + $columns],
            'daily' => ['API.get', ['period' => 'day'] + $period + $columns],
            'channels' => ['Referrers.getReferrerType', $period],
            'pages' => ['Actions.getPageTitles', $period + $top + ['filter_sort_column' => 'nb_hits']],
            'events' => ['Events.getName', $period + $top + ['filter_sort_column' => 'nb_events']],
            'chatbots' => ['BotTracking.getAIChatbotRequests', $period + $top + ['filter_sort_column' => 'requests']],
            'performance' => ['PagePerformance.get', ['period' => 'day'] + $period],
        ];
        if ($dimension = config::dimensions()['course_shortname'] ?? 0) {
            $requests['courses'] = [
                'CustomDimensions.getCustomDimension',
                $period + $top + ['idDimension' => $dimension, 'filter_sort_column' => 'nb_hits'],
            ];
        }
        $reports = connection::reports($requests);
        if (!isset($reports['total'], $reports['daily'])) {
            return null;
        }

        $courses = self::table(
            'topcourses',
            'course',
            $reports['courses'] ?? [],
            'nb_hits',
            'pageviews',
            self::course_link(...)
        );
        if (!$dimension) {
            $courses['empty'] = get_string('topcourses_dimension', 'local_matomositekit');
        }
        $tables = [$courses];
        $tables[] = self::table('toppages', 'page', $reports['pages'] ?? [], 'nb_hits', 'pageviews');
        $tables[] = self::table('topevents', 'event', $reports['events'] ?? [], 'nb_events', 'events');
        // Matomo knows them since 5.7.
        if (isset($reports['chatbots'])) {
            $tables[] = self::table(
                'aichatbots',
                'aichatbot',
                $reports['chatbots'],
                'requests',
                'requests',
                null,
                'visits_acquired'
            );
        }

        return [
            'kpis' => self::kpis([
                ['visits', 'nb_visits', self::number(...)],
                ['pageviews', 'nb_pageviews', self::number(...)],
                ['bouncerate', 'bounce_rate', self::percentage(...)],
                ['visitduration', 'avg_time_on_site', self::duration(...)],
            ], $reports['total'], $reports['previous'] ?? []),
            'charts' => array_values(array_filter([
                self::evolution($reports['daily'], 'nb_visits', 'nb_pageviews'),
                self::channels($reports['channels'] ?? []),
            ])),
            'tables' => $tables,
            'performance' => self::performance($reports['performance'] ?? []),
        ];
    }

    /**
     * Audience of one course.
     *
     * @param \stdClass $course
     * @param int $days
     * @return array|null Null when Matomo does not answer.
     */
    public static function course(\stdClass $course, int $days): ?array {
        $period = self::period($days);
        $dimension = config::dimensions()['course_shortname'] ?? 0;
        // Matomo stores a plus sign as a space.
        $name = trim(str_replace('+', ' ', $course->shortname));
        if ($dimension && self::shares_name($course, $name)) {
            $dimension = 0;
        }
        if ($dimension) {
            $method = 'CustomDimensions.getCustomDimension';
            // Matomo decodes labels once more.
            $filter = ['idDimension' => $dimension, 'label' => rawurlencode($name)];
        } else {
            // Without the custom dimension, only the main page of the course is known.
            $method = 'Actions.getPageUrl';
            $filter = ['pageUrl' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false)];
        }
        $reports = connection::reports([
            'total' => [$method, $period + $filter],
            'previous' => [$method, self::period($days, 1) + $filter],
            'daily' => [$method, ['period' => 'day'] + $period + $filter],
        ]);
        if (!isset($reports['total'], $reports['daily'])) {
            return null;
        }
        // Matomo may understand a label otherwise, and answer with another course.
        $own = static function ($rows) use ($dimension, $name): array {
            $row = self::rows(is_array($rows) ? $rows : [])[0] ?? [];
            return !$dimension || html_entity_decode((string) ($row['label'] ?? ''), ENT_QUOTES) === $name ? $row : [];
        };
        $total = $own($reports['total']);
        $daily = array_map($own, $reports['daily']);

        $tables = [];
        if ($dimension && !empty($total['idsubdatatable'])) {
            $pages = connection::reports(['pages' => ['CustomDimensions.getCustomDimension', $period + [
                'idDimension' => $dimension,
                'idSubtable' => $total['idsubdatatable'],
                'filter_limit' => -1,
            ]]]);
            $tables[] = self::table(
                'topactivities',
                'activity',
                self::activities($course, $pages['pages'] ?? []),
                'nb_hits',
                'pageviews',
                static fn(string $label, array $row): ?\moodle_url => $row['moodleurl']
            );
        }

        return [
            'kpis' => self::kpis([
                ['pageviews', 'nb_hits', self::number(...)],
                ['visits', 'nb_visits', self::number(...)],
                ['timeonpage', $dimension ? 'avg_time_on_dimension' : 'avg_time_on_page', self::duration(...)],
                ['exitrate', 'exit_rate', self::percentage(...)],
            ], $total, $own($reports['previous'] ?? [])),
            'charts' => array_map(
                static fn(array $chart): array => ['column' => 'col-12'] + $chart,
                array_values(array_filter([self::evolution($daily, 'nb_visits', 'nb_hits')]))
            ),
            'tables' => $tables,
            'limited' => !$dimension,
        ];
    }

    /**
     * Whether Matomo cannot tell a course from another one, as with "C" and "C+".
     *
     * @param \stdClass $course
     * @param string $name Short name, as Matomo stores it.
     * @return bool
     */
    protected static function shares_name(\stdClass $course, string $name): bool {
        global $DB;
        $select = "TRIM(REPLACE(shortname, '+', ' ')) = :name AND id <> :id";
        return $DB->record_exists_select('course', $select, ['name' => $name, 'id' => $course->id]);
    }

    /**
     * Address of the same period in Matomo.
     *
     * @param int $days
     * @return string
     */
    public static function matomo_url(int $days): string {
        $parameters = ['module' => 'CoreHome', 'action' => 'index', 'idSite' => config::site_id()] + self::period($days);
        return config::host() . '/index.php?' . http_build_query($parameters, '', '&');
    }

    /**
     * Sums the pages of each activity of a course.
     *
     * @param \stdClass $course
     * @param array $pages
     * @return array[] Rows, the most viewed first.
     */
    protected static function activities(\stdClass $course, array $pages): array {
        $modinfo = get_fast_modinfo($course);
        $rows = [];
        foreach (self::rows($pages) as $page) {
            $address = html_entity_decode((string) ($page['label'] ?? ''));
            if (!preg_match('#/mod/[a-z0-9_]+/[a-z_]+\.php\?(?:.*&)?(?:id|cmid)=(\d+)#', $address, $matches)) {
                continue;
            }
            $cm = $modinfo->cms[(int) $matches[1]] ?? null;
            if (!$cm || !$cm->uservisible) {
                continue;
            }
            $rows[$cm->id] ??= [
                'label' => $cm->get_formatted_name(),
                'nb_visits' => 0,
                'nb_hits' => 0,
                'moodleurl' => $cm->url,
            ];
            $rows[$cm->id]['nb_visits'] += (int) ($page['nb_visits'] ?? 0);
            $rows[$cm->id]['nb_hits'] += (int) ($page['nb_hits'] ?? 0);
        }
        usort($rows, static fn(array $a, array $b): int => $b['nb_hits'] <=> $a['nb_hits']);
        return array_slice($rows, 0, self::ROWS);
    }

    /**
     * Address of the report of a course, from its short name.
     *
     * @param string $shortname
     * @return \moodle_url|null
     */
    protected static function course_link(string $shortname): ?\moodle_url {
        global $DB;
        $id = $DB->get_field('course', 'id', ['shortname' => $shortname], IGNORE_MULTIPLE);
        return $id ? new \moodle_url('/local/matomositekit/course.php', ['id' => $id]) : null;
    }

    /**
     * Request parameters of a period that ends yesterday.
     *
     * @param int $days
     * @param int $back Number of periods to go back.
     * @return array
     */
    protected static function period(int $days, int $back = 0): array {
        $end = strtotime('-' . (1 + $days * $back) . ' days');
        $start = strtotime('-' . ($days * ($back + 1)) . ' days');
        return ['period' => 'range', 'date' => date('Y-m-d', $start) . ',' . date('Y-m-d', $end)];
    }

    /**
     * Key figures with their change since the previous period.
     *
     * @param array[] $metrics String, report column and formatter of each metric.
     * @param array $total
     * @param array $previous
     * @return array[]
     */
    protected static function kpis(array $metrics, array $total, array $previous): array {
        $kpis = [];
        foreach ($metrics as [$string, $column, $format]) {
            $value = (float) ($total[$column] ?? 0);
            $before = (float) ($previous[$column] ?? 0);
            $change = $before > 0 ? (int) round(($value - $before) / $before * 100) : null;
            $kpis[] = [
                'label' => get_string($string, 'local_matomositekit'),
                'value' => $format($value),
                'haschange' => $change !== null,
                'change' => ($change > 0 ? '+' : '') . $change . '%',
            ];
        }
        return $kpis;
    }

    /**
     * Visits and page views of each day.
     *
     * @param array $daily
     * @param string $visits
     * @param string $pageviews
     * @return array|null
     */
    protected static function evolution(array $daily, string $visits, string $pageviews): ?array {
        $chart = new chart_line();
        $chart->set_labels(self::days($daily));
        $chart->add_series(new chart_series(get_string('visits', 'local_matomositekit'), self::column($daily, $visits)));
        $chart->add_series(new chart_series(get_string('pageviews', 'local_matomositekit'), self::column($daily, $pageviews)));
        $chart->get_yaxis(0, true)->set_min(0);
        return self::chart('visitsoverview', $chart, 'col-lg-8');
    }

    /**
     * Share of each channel.
     *
     * @param array $data
     * @return array|null
     */
    protected static function channels(array $data): ?array {
        $rows = array_filter(self::rows($data), static fn(array $row): bool => !empty($row['nb_visits']));
        if (!$rows) {
            return null;
        }
        $chart = new chart_pie();
        $chart->set_doughnut(true);
        $chart->set_labels(array_column($rows, 'label'));
        $chart->add_series(new chart_series(
            get_string('visits', 'local_matomositekit'),
            array_map('intval', array_column($rows, 'nb_visits'))
        ));
        return self::chart('acquisition', $chart, 'col-lg-4');
    }

    /**
     * Time that the pages take to load.
     *
     * @param array $daily
     * @return array|null
     */
    protected static function performance(array $daily): ?array {
        $columns = [
            'avg_time_network',
            'avg_time_server',
            'avg_time_transfer',
            'avg_time_dom_processing',
            'avg_time_dom_completion',
            'avg_time_on_load',
        ];
        $chart = new chart_bar();
        $chart->set_stacked(true);
        $chart->set_labels(self::days($daily));
        $sum = 0;
        foreach ($columns as $column) {
            $values = self::column($daily, $column);
            $sum += array_sum($values);
            $chart->add_series(new chart_series(get_string($column, 'local_matomositekit'), $values));
        }
        return $sum > 0 ? self::chart('performance', $chart, 'col-12') : null;
    }

    /**
     * Wraps a chart with its title.
     *
     * @param string $string
     * @param \core\chart_base $chart
     * @param string $column Width in the grid.
     * @return array
     */
    protected static function chart(string $string, \core\chart_base $chart, string $column): array {
        global $OUTPUT;
        return [
            'title' => get_string($string, 'local_matomositekit'),
            'chart' => $OUTPUT->render_chart($chart),
            'column' => $column,
        ];
    }

    /**
     * First rows of a Matomo report.
     *
     * @param string $title
     * @param string $label Title of the first column.
     * @param array $data
     * @param string $column Report column of the last one.
     * @param string $columntitle
     * @param callable|null $link Gives the address of a row, from its label.
     * @param string $visits Report column of the visits.
     * @return array
     */
    protected static function table(
        string $title,
        string $label,
        array $data,
        string $column,
        string $columntitle,
        ?callable $link = null,
        string $visits = 'nb_visits'
    ): array {
        $rows = [];
        foreach (self::rows($data) as $row) {
            $name = html_entity_decode((string) ($row['label'] ?? ''), ENT_QUOTES);
            $url = $link ? $link($name, $row) : null;
            $rows[] = [
                'label' => $name,
                'url' => $url ? $url->out(false) : null,
                'visits' => self::number((float) ($row[$visits] ?? 0)),
                'value' => self::number((float) ($row[$column] ?? 0)),
            ];
        }
        return [
            'title' => get_string($title, 'local_matomositekit'),
            'labeltitle' => get_string($label, 'local_matomositekit'),
            'valuetitle' => get_string($columntitle, 'local_matomositekit'),
            'hasrows' => (bool) $rows,
            'rows' => $rows,
            'empty' => get_string('nodata', 'local_matomositekit'),
        ];
    }

    /**
     * Names of the days of a report.
     *
     * @param array $daily
     * @return string[]
     */
    protected static function days(array $daily): array {
        $format = get_string('strftimedateshort', 'langconfig');
        return array_map(static fn($day): string => userdate(strtotime("$day 12:00"), $format), array_keys($daily));
    }

    /**
     * One column of daily reports, which Matomo omits on days without visit.
     *
     * @param array $daily
     * @param string $column
     * @return float[]
     */
    protected static function column(array $daily, string $column): array {
        return array_values(array_map(
            static fn($row): float => is_array($row) && is_scalar($row[$column] ?? null) ? (float) $row[$column] : 0.0,
            $daily
        ));
    }

    /**
     * Rows of a report, whatever Matomo has answered.
     *
     * @param array $data
     * @return array[]
     */
    protected static function rows(array $data): array {
        return array_values(array_filter($data, 'is_array'));
    }

    /**
     * Formats a number.
     *
     * @param float $value
     * @return string
     */
    protected static function number(float $value): string {
        return number_format($value, 0, get_string('decsep', 'langconfig'), get_string('thousandssep', 'langconfig'));
    }

    /**
     * Formats a percentage.
     *
     * @param float $value
     * @return string
     */
    protected static function percentage(float $value): string {
        return format_float($value, 0) . '%';
    }

    /**
     * Formats a number of seconds.
     *
     * @param float $value
     * @return string
     */
    protected static function duration(float $value): string {
        return $value >= 1 ? format_time((int) $value) : '0 ' . get_string('secs');
    }
}
