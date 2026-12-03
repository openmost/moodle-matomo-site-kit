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
 * Describes the current page, for the dataLayer and the custom dimensions.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page_context {
    /** @var string[] Values that can be sent to custom dimensions. */
    public const DIMENSION_KEYS = [
        'course_shortname',
        'page_type',
        'course_name',
        'course_category',
        'course_tags',
        'section_name',
        'activity_type',
        'activity_name',
        'activity_tags',
        'tag_name',
        'user_role',
        'user_login_status',
        'locale',
    ];

    /** @var string[] Names of the page types that Moodle calls otherwise. */
    protected const PAGE_TYPES = [
        'site-index' => 'home',
        'my-index' => 'dashboard',
        'my-courses' => 'my_courses',
        'course-index' => 'course_list',
        'course-index-category' => 'course_category',
        'course-search' => 'search',
        'search-index' => 'search',
        'mod-forum-search' => 'search',
        'enrol-index' => 'course_enrolment',
        'login-index' => 'login',
        'login-signup' => 'sign_up',
        'tag-index' => 'tag',
        'tag-search' => 'search',
        'admin-tool-policy-view' => 'legal',
        'admin-tool-policy-viewall' => 'legal',
    ];

    /** @var array[] Search pages: parameters that may hold the words, and category. */
    protected const SEARCHES = [
        '/course/search.php' => [['q', 'search'], 'courses'],
        '/course/index.php' => [['search'], 'courses'],
        '/search/index.php' => [['q'], 'global'],
        '/mod/forum/search.php' => [['search', 'words'], 'forums'],
        '/tag/search.php' => [['query'], 'tags'],
    ];

    /**
     * Values of the page. Names of people are never part of them.
     *
     * @param \moodle_page $page
     * @param int $status HTTP status of the page.
     * @return array
     */
    public static function build(\moodle_page $page, int $status): array {
        // Moodle may have refused the course or the activity of an error page.
        $refused = $status === 403 || $status === 404;
        $values = [
            'page_type' => $refused ? 'error_' . $status : self::page_type($page->pagetype),
            'locale' => str_replace('_', '-', current_language()),
            'user_login_status' => isloggedin() && !isguestuser() ? 'logged_in' : 'logged_out',
            'user_role' => self::role($page->context),
        ];
        if ($page->course->id != SITEID && !$refused) {
            $values += self::course($page->course);
            $courseid = (int) $page->course->id;
            $values += self::cached("course_$courseid", static fn(): array => [
                'course_tags' => self::tags('core', 'course', $courseid),
            ] + self::course_fields($courseid));
            $values['section_name'] = self::section_name($page, $values['page_type']);
        } else if ($page->category) {
            $values['course_category'] = self::category_name((int) $page->category->id);
        } else if ($values['page_type'] === 'course_category') {
            // Moodle gives the same type to the list of all the courses.
            $values['page_type'] = 'course_list';
        }
        if ($page->cm && !$refused) {
            $values += self::activity($page->cm);
            $cmid = (int) $page->cm->id;
            $values += self::cached("course_modules_$cmid", static fn(): array => [
                'activity_tags' => self::tags('core', 'course_modules', $cmid),
            ]);
        }
        if ($page->pagetype === 'tag-index') {
            $values['tag_name'] = self::tag_name();
        }

        $hook = new hook\page_context_built($page, array_filter($values, static fn($value): bool => $value !== ''));
        \core\di::get(\core\hook\manager::class)->dispatch($hook);
        return $hook->get_values();
    }

    /**
     * Values that cost database queries on each page. The observer forgets them when they change.
     *
     * @param string $key
     * @param callable $build
     * @return string[]
     */
    protected static function cached(string $key, callable $build): array {
        $cache = \cache::make('local_matomositekit', 'labels');
        $languages = $cache->get($key) ?: [];
        $language = current_language();
        if (!isset($languages[$language])) {
            $languages[$language] = $build();
            $cache->set($key, $languages);
        }
        return $languages[$language];
    }

    /**
     * Type of a page, the same in every language.
     *
     * @param string $pagetype Page type of Moodle, such as "mod-quiz-view".
     * @return string
     */
    public static function page_type(string $pagetype): string {
        if (isset(self::PAGE_TYPES[$pagetype])) {
            return self::PAGE_TYPES[$pagetype];
        }
        if (preg_match('/^mod-[a-z0-9_]+-view$/', $pagetype)) {
            return 'activity';
        }
        if (preg_match('/^course-(view-)?section/', $pagetype)) {
            return 'course_section';
        }
        if (str_starts_with($pagetype, 'course-view')) {
            return 'course';
        }
        return str_replace('-', '_', $pagetype);
    }

    /**
     * Values of a course.
     *
     * @param \stdClass $course
     * @return array
     */
    public static function course(\stdClass $course): array {
        return array_filter([
            'course_id' => (int) $course->id,
            'course_name' => self::format($course->fullname, \context_course::instance($course->id)),
            // Moodle keeps it unique, so it identifies the course in Matomo.
            'course_shortname' => trim($course->shortname),
            'course_category' => self::category_name((int) $course->category),
        ], static fn($value): bool => $value !== '');
    }

    /**
     * Values of an activity.
     *
     * @param \cm_info $cm
     * @return array
     */
    public static function activity(\cm_info $cm): array {
        return [
            'activity_id' => (int) $cm->id,
            'activity_type' => $cm->modname,
            'activity_name' => self::format($cm->name, $cm->context),
        ];
    }

    /**
     * Values that can be sent to custom dimensions, with their label.
     *
     * @return string[]
     */
    public static function dimension_options(): array {
        $options = [];
        foreach (self::DIMENSION_KEYS as $key) {
            $options[$key] = get_string("dimension_$key", 'local_matomositekit');
        }
        foreach (self::public_course_fields() as $key => $field) {
            $name = self::format($field->get('name'), \context_system::instance());
            $options[$key] = get_string('dimension_course_field', 'local_matomositekit', $name);
        }
        return $options;
    }

    /**
     * Custom fields of the courses that everyone can see, keyed by the name of their value.
     *
     * @return \core_customfield\field_controller[]
     */
    protected static function public_course_fields(): array {
        $fields = [];
        foreach (\core_course\customfield\course_handler::create()->get_fields() as $field) {
            $visible = $field->get_configdata_property('visibility') == \core_course\customfield\course_handler::VISIBLETOALL;
            // Text areas are contents, not a classification.
            if ($visible && $field->get('type') !== 'textarea') {
                $fields['course_field_' . $field->get('shortname')] = $field;
            }
        }
        return $fields;
    }

    /**
     * Values of the custom fields of a course.
     *
     * @param int $courseid
     * @return string[]
     */
    protected static function course_fields(int $courseid): array {
        $fields = self::public_course_fields();
        if (!$fields) {
            return [];
        }
        $byid = [];
        foreach ($fields as $key => $field) {
            $byid[$field->get('id')] = $key;
        }
        $values = [];
        foreach (\core_course\customfield\course_handler::create()->get_instance_data($courseid, true) as $data) {
            $key = $byid[$data->get_field()->get('id')] ?? null;
            if ($key !== null) {
                $values[$key] = trim(html_to_text((string) $data->export_value(), 0, false));
            }
        }
        return $values;
    }

    /**
     * Names of the tags of an item.
     *
     * @param string $component
     * @param string $type
     * @param int $id
     * @return string
     */
    protected static function tags(string $component, string $type, int $id): string {
        if (!\core_tag_tag::is_enabled($component, $type)) {
            return '';
        }
        $all = \core_tag_tag::BOTH_STANDARD_AND_NOT;
        return implode(', ', \core_tag_tag::get_item_tags_array($component, $type, $id, $all, 0, false));
    }

    /**
     * Name of the tag that the page is about.
     *
     * @return string
     */
    protected static function tag_name(): string {
        $id = optional_param('id', 0, PARAM_INT);
        $name = optional_param('tag', '', PARAM_TAG);
        $found = $id ? [\core_tag_tag::get($id)] : \core_tag_tag::guess_by_name($name);
        $tag = reset($found);
        return $tag ? $tag->get_display_name(false) : '';
    }

    /**
     * Name of the section that the page shows.
     *
     * @param \moodle_page $page
     * @param string $type Type of the page.
     * @return string
     */
    protected static function section_name(\moodle_page $page, string $type): string {
        if ($page->cm) {
            $section = $page->cm->get_section_info();
        } else if ($type === 'course_section') {
            $section = get_fast_modinfo($page->course)->get_section_info_by_id(optional_param('id', 0, PARAM_INT));
        }
        return empty($section) || !$section->uservisible
            ? ''
            : trim(html_entity_decode(strip_tags(get_section_name($page->course, $section)), ENT_QUOTES));
    }

    /**
     * Formats a name as text.
     *
     * @param string $name
     * @param \context $context
     * @return string
     */
    protected static function format(string $name, \context $context): string {
        return trim(format_string($name, true, ['context' => $context, 'escape' => false]));
    }

    /**
     * Name of a category.
     *
     * @param int $id
     * @return string
     */
    protected static function category_name(int $id): string {
        $category = $id ? \core_course_category::get($id, IGNORE_MISSING) : null;
        return $category && $category->visible ? self::format($category->name, $category->get_context()) : '';
    }

    /**
     * Roles of the user where they are, such as "student".
     *
     * @param \context $context
     * @return string
     */
    protected static function role(\context $context): string {
        global $CFG, $DB;

        if (!isloggedin() || isguestuser()) {
            return '';
        }
        if (is_siteadmin()) {
            return 'admin';
        }
        // Everyone has the default roles, they say nothing.
        $default = [(int) ($CFG->defaultuserroleid ?? 0), (int) ($CFG->defaultfrontpageroleid ?? 0)];
        $ids = array_diff(tracking_policy::role_ids($context), $default);
        if (!$ids) {
            return 'user';
        }
        [$sql, $params] = $DB->get_in_or_equal($ids);
        return implode(', ', $DB->get_fieldset_select('role', 'shortname', "id $sql ORDER BY sortorder", $params));
    }

    /**
     * The search that the page answers, if any.
     *
     * @param string $path Path of the page in Moodle.
     * @return array|null Keyword and category.
     */
    public static function search(string $path): ?array {
        if (!isset(self::SEARCHES[$path]) || optional_param('page', 0, PARAM_INT) > 0) {
            return null;
        }
        [$names, $category] = self::SEARCHES[$path];
        foreach ($names as $name) {
            $keyword = trim(optional_param($name, '', PARAM_TEXT));
            if ($keyword !== '') {
                return ['keyword' => \core_text::substr($keyword, 0, 200), 'category' => $category];
            }
        }
        return null;
    }

    /**
     * The paid course that an enrolment page offers, if any.
     *
     * @param \moodle_page $page
     * @return array|null Item and currency.
     */
    public static function offer(\moodle_page $page): ?array {
        global $DB;

        if ($page->pagetype !== 'enrol-index' || !enrol_is_enabled('fee')) {
            return null;
        }
        $conditions = ['courseid' => $page->course->id, 'enrol' => 'fee', 'status' => ENROL_INSTANCE_ENABLED];
        $instances = $DB->get_records('enrol', $conditions, 'sortorder, id', 'id, cost, currency', 0, 1);
        $instance = reset($instances);
        if (!$instance) {
            return null;
        }
        $cost = (float) $instance->cost > 0 ? (float) $instance->cost : (float) get_config('enrol_fee', 'cost');
        return $cost > 0 ? ['item' => self::item($page->course, $cost), 'currency' => $instance->currency] : null;
    }

    /**
     * A course, as an ecommerce item of Google Analytics 4.
     *
     * @param \stdClass $course
     * @param float $price
     * @return array
     */
    public static function item(\stdClass $course, float $price): array {
        $values = self::course($course);
        return [
            'item_id' => $values['course_shortname'] ?? (string) $course->id,
            'item_name' => $values['course_name'] ?? '',
            'item_category' => $values['course_category'] ?? '',
            'price' => $price,
            'quantity' => 1,
        ];
    }
}
