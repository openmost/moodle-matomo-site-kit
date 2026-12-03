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
 * Tests of the values of a page.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\page_context
 * @covers     \local_matomositekit\hook\page_context_built
 */
final class page_context_test extends tests\matomo_testcase {
    /**
     * A visitor on the home page.
     */
    public function test_visitor(): void {
        $this->assertSame(
            ['page_type' => 'home', 'locale' => 'en', 'user_login_status' => 'logged_out'],
            page_context::build($this->page('/', 'site-index'), 200)
        );
        $this->assertSame('error_404', page_context::build($this->page('/error/', 'error'), 404)['page_type']);
    }

    /**
     * A student in an activity, with everything that classifies it.
     */
    public function test_activity(): void {
        $generator = $this->getDataGenerator();
        $fields = $generator->get_plugin_generator('core_customfield');
        $category = $fields->create_category();
        foreach (['level' => 2, 'secret' => 0] as $shortname => $visibility) {
            $fields->create_field([
                'categoryid' => $category->get('id'),
                'shortname' => $shortname,
                'type' => 'text',
                'configdata' => ['visibility' => $visibility],
            ]);
        }
        $course = $generator->create_course([
            'fullname' => 'R&D "basics"',
            'shortname' => 'RD1',
            'category' => $generator->create_category(['name' => 'Science'])->id,
            'tags' => ['Lab', 'Maths'],
            'customfield_level' => 'Beginner',
            'customfield_secret' => 'Budget',
        ]);
        $quiz = $generator->create_module('quiz', ['course' => $course->id, 'name' => 'Exam', 'section' => 0, 'tags' => ['Final']]);
        $this->setUser($generator->create_and_enrol($course, 'student'));
        $cm = get_fast_modinfo($course)->get_cm($quiz->cmid);

        $values = page_context::build($this->page('/mod/quiz/view.php', 'mod-quiz-view', $course, $cm), 200);
        $this->assertArrayNotHasKey('course_field_secret', $values);
        $this->assertNotEmpty($values['section_name']);
        unset($values['section_name']);
        $this->assertEquals([
            'page_type' => 'activity',
            'locale' => 'en',
            'user_login_status' => 'logged_in',
            'user_role' => 'student',
            'course_id' => $course->id,
            'course_name' => 'R&D "basics"',
            'course_shortname' => 'RD1',
            'course_category' => 'Science',
            'course_tags' => 'Lab, Maths',
            'course_field_level' => 'Beginner',
            'activity_id' => $quiz->cmid,
            'activity_type' => 'quiz',
            'activity_name' => 'Exam',
            'activity_tags' => 'Final',
        ], $values);

        $options = page_context::dimension_options();
        $this->assertArrayHasKey('course_field_level', $options);
        $this->assertArrayNotHasKey('course_field_secret', $options);
    }

    /**
     * Pages have the same type in every course format.
     */
    public function test_page_type(): void {
        $this->assertSame('course', page_context::page_type('course-view-topics'));
        $this->assertSame('course_section', page_context::page_type('course-view-section-weeks'));
        $this->assertSame('activity', page_context::page_type('mod-forum-view'));
        $this->assertSame('mod_quiz_attempt', page_context::page_type('mod-quiz-attempt'));
        $this->assertSame('dashboard', page_context::page_type('my-index'));
    }

    /**
     * Moodle gives the same type to a category and to the list of all the courses.
     */
    public function test_course_list(): void {
        set_config('forcelogin', 0);
        $values = page_context::build($this->page('/course/index.php', 'course-index-category'), 200);
        $this->assertSame('course_list', $values['page_type']);
        $page = new \moodle_page();
        $page->set_category_by_id($this->getDataGenerator()->create_category(['name' => 'Art'])->id);
        $page->set_pagetype('course-index-category');
        $values = page_context::build($page, 200);
        $this->assertSame(['course_category', 'Art'], [$values['page_type'], $values['course_category']]);
        set_config('forcelogin', 1);
        $this->assertArrayNotHasKey('course_category', page_context::build($page, 200));
    }

    /**
     * A search counts once, whatever the number of result pages.
     */
    public function test_search(): void {
        $_GET = ['search' => ' maths '];
        $this->assertSame(['keyword' => 'maths', 'category' => 'courses'], page_context::search('/course/search.php'));
        $this->assertNull(page_context::search('/course/view.php'));
        $_GET['page'] = 2;
        $this->assertNull(page_context::search('/course/search.php'));
        $_GET = [];
        $this->assertNull(page_context::search('/course/search.php'));
    }

    /**
     * Other plugins can change the values.
     */
    public function test_hook(): void {
        $this->redirectHook(hook\page_context_built::class, static function (hook\page_context_built $hook): void {
            $hook->set_value('campus', 'Paris');
            $hook->set_value('locale', null);
        });
        $values = page_context::build($this->page('/', 'site-index'), 200);
        $this->assertSame('Paris', $values['campus']);
        $this->assertArrayNotHasKey('locale', $values);
    }

    /**
     * Labels are read once, and again when they change.
     */
    public function test_labels(): void {
        global $DB;

        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['tags' => ['Lab']]);
        $page = $this->page('/course/view.php', 'course-view-topics', $course);
        $this->assertSame('Lab', page_context::build($page, 200)['course_tags']);
        $reads = $DB->perf_get_reads();
        page_context::build($page, 200);
        $this->assertSame($reads, $DB->perf_get_reads());

        \core_tag_tag::set_item_tags('core', 'course', $course->id, \context_course::instance($course->id), ['Maths']);
        $this->assertSame('Maths', page_context::build($page, 200)['course_tags']);
        $tag = \core_tag_tag::get_by_name(0, 'Maths', '*');
        $tag->update(['rawname' => 'Algebra']);
        $this->assertSame('Algebra', page_context::build($page, 200)['course_tags']);
    }

    /**
     * An error page does not describe the course that was refused, nor a page a hidden category.
     */
    public function test_refused(): void {
        $category = $this->getDataGenerator()->create_category(['name' => 'Secret', 'visible' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $category->id, 'shortname' => 'S1', 'visible' => 1]);
        $page = $this->page('/enrol/index.php', 'enrol-index', $course);
        $this->assertArrayNotHasKey('course_shortname', page_context::build($page, 404));
        $values = page_context::build($page, 200);
        $this->assertSame('S1', $values['course_shortname']);
        $this->assertArrayNotHasKey('course_category', $values);
    }
}
