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
 * Tests of the reports and of the connection test.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\report_builder
 * @covers     \local_matomositekit\connection
 * @covers     \local_matomositekit\connection_test
 */
final class report_builder_test extends tests\matomo_testcase {
    /**
     * A course with its activities.
     */
    public function test_course(): void {
        $this->setAdminUser();
        $this->configure(['token' => 'secret', 'dimensions' => ['course_shortname' => 1]]);
        $course = $this->getDataGenerator()->create_course(['shortname' => 'C++ & co']);
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id, 'name' => 'Exam']);
        $row = static fn(int $hits): array => [[
            'label' => 'C   &amp; co',
            'nb_visits' => 2,
            'nb_hits' => $hits,
            'avg_time_on_dimension' => 65,
            'exit_rate' => '40%',
            'idsubdatatable' => 8,
        ]];
        $this->matomo_answers(
            [$row(30), $row(20), ['2026-12-01' => $row(10), '2026-12-02' => []]],
            [[
                ['label' => 'moodle.example.com/course/view.php?id=' . $course->id, 'nb_visits' => 9, 'nb_hits' => 9],
                ['label' => "moodle.example.com/mod/quiz/view.php?id=$quiz->cmid", 'nb_visits' => 3, 'nb_hits' => 4],
                ['label' => "example.com/mod/quiz/attempt.php?attempt=1&amp;cmid=$quiz->cmid", 'nb_visits' => 1, 'nb_hits' => 6],
                ['label' => 'moodle.example.com/mod/quiz/view.php?id=999999', 'nb_visits' => 5, 'nb_hits' => 5],
            ]]
        );
        $report = report_builder::course($course, 7);
        $this->assertFalse($report['limited']);
        $this->assertCount(1, $report['tables']);
        $json = json_encode($report['tables'][0]);
        $this->assertStringContainsString('Exam', $json);
        $this->assertStringNotContainsString('999999', $json);
        $this->assertCount(4, $report['kpis']);

        parse_str($this->sent()['urls'][0], $request);
        $this->assertSame(rawurlencode('C   & co'), $request['label']);

        // The second time, nothing is asked to Matomo.
        report_builder::course($course, 7);
        $this->assertCount(2, $this->requests);
    }

    /**
     * A teacher cannot read another course by renaming their own.
     */
    public function test_course_name(): void {
        $this->configure(['token' => 'secret', 'dimensions' => ['course_shortname' => 1]]);
        $this->getDataGenerator()->create_course(['shortname' => 'BIO101']);
        $row = [['label' => 'BIO101', 'nb_visits' => 2, 'nb_hits' => 77]];

        $course = $this->getDataGenerator()->create_course(['shortname' => 'BIO%3101']);
        $this->matomo_answers([$row, $row, ['2026-12-01' => $row]]);
        $this->assertStringNotContainsString('77', json_encode(report_builder::course($course, 7)['kpis']));

        $course = $this->getDataGenerator()->create_course(['shortname' => 'BIO101+']);
        $this->matomo_answers([[], [], []]);
        report_builder::course($course, 7);
        parse_str($this->sent()['urls'][0], $request);
        $this->assertSame('Actions.getPageUrl', $request['method']);
    }

    /**
     * One missing plugin of Matomo does not break the report.
     */
    public function test_site(): void {
        $this->configure(['token' => 'secret']);
        $refused = ['result' => 'error', 'message' => 'The plugin PagePerformance is not enabled.'];
        $chatbots = [['label' => 'Claude', 'requests' => 9, 'visits_acquired' => 2]];
        $total = ['nb_visits' => 10, 'nb_pageviews' => 40, 'bounce_rate' => '10%', 'avg_time_on_site' => 90];
        $this->matomo_answers([$total, $total, ['2026-12-01' => $total], [], [], [], $chatbots, $refused]);
        $report = report_builder::site(7);
        [$courses, , , $bots] = $report['tables'];
        $this->assertStringContainsString('Course short name', $courses['empty']);
        $this->assertSame(['Claude', '2', '9'], [$bots['rows'][0]['label'], $bots['rows'][0]['visits'], $bots['rows'][0]['value']]);
        $this->assertCount(4, $report['kpis']);
        $this->assertStringNotContainsString('secret', json_encode($report));

        $this->matomo_answers(['result' => 'error', 'message' => 'Bad token secret']);
        $this->assertNull(report_builder::site(14));
        $this->assertNull(report_builder::site(14));
        $this->assertCount(1, $this->requests);
    }

    /**
     * The test explains what is wrong.
     */
    public function test_connection(): void {
        $script = new \GuzzleHttp\Psr7\Response(200, [], 'Matomo');
        $site = ['name' => 'Academy', 'excluded_parameters' => ''];
        $this->matomo_answers(new \GuzzleHttp\Psr7\Response(404));
        $this->assertSame('testnoscript', connection_test::run()[0]);
        $this->matomo_answers($script);
        $this->assertSame('testscript', connection_test::run()[0]);
        set_config('curlsecurityblockedhosts', '127.0.0.0/8');
        $this->configure(['host' => 'http://127.0.0.1']);
        $this->assertSame('testblocked', connection_test::run()[0]);
        $this->configure(['host' => 'https://matomo.example.com', 'token' => 'secret']);
        $this->matomo_answers($script, ['result' => 'error', 'message' => 'no']);
        $this->assertSame('testtoken', connection_test::run()[0]);
        $this->matomo_answers($script, $site, ['value' => 'fbclid,ID']);
        $this->assertSame('testexcluded', connection_test::run()[0]);
        $this->matomo_answers($script, $site, ['value' => 'fbclid,cmid']);
        $this->assertSame('testok', connection_test::run()[0]);
        $this->assertSame('', $this->requests[1]['request']->getUri()->getQuery());
    }
}
