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
 * Tests of the requests sent by PHP.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\server_tracker
 * @covers     \local_matomositekit\connection
 */
final class server_tracker_test extends tests\matomo_testcase {
    /**
     * AI chatbots are not other bots.
     */
    public function test_user_agents(): void {
        $chatgpt = 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko); compatible; ChatGPT-User/1.0; +https://openai.com/bot';
        $this->assertTrue(server_tracker::is_chatbot($chatgpt));
        $chatbots = [
            'ChatGPT-User', 'MistralAI-User', 'Gemini-Deep-Research', 'Claude-User', 'Perplexity-User',
            'Google-GeminiNotebook', 'Google-NotebookLM',
        ];
        foreach ($chatbots as $name) {
            $this->assertTrue(server_tracker::is_chatbot("Mozilla/5.0 (compatible; $name/1.0)"), $name);
        }
        // Matomo does not store these agents, and they are not people either.
        foreach (['GPTBot', 'GoogleAgent-Mariner', 'Google-Extended', 'Google-CloudVertexBot', 'Devin', 'NovaAct'] as $name) {
            $this->assertFalse(server_tracker::is_chatbot("Mozilla/5.0 (compatible; $name/1.0)"), $name);
            $this->assertFalse(server_tracker::is_visitor("Mozilla/5.0 (compatible; $name/1.0)"), $name);
        }
        $this->assertFalse(server_tracker::is_chatbot('Mozilla/5.0 (compatible; Googlebot/2.1)'));
        $this->assertFalse(server_tracker::is_visitor('Mozilla/5.0 (compatible; Googlebot/2.1)'));
        $this->assertFalse(server_tracker::is_visitor(''));
        $this->assertTrue(server_tracker::is_visitor('Mozilla/5.0 (Linux; Android 13; CUBOT P80) Chrome/140.0'));
    }

    /**
     * A page, a search, an offer and the events before it.
     */
    public function test_visit_requests(): void {
        $this->configure(['method' => 'server', 'token' => 'secret', 'dimensions' => ['page_type' => 2, 'course_shortname' => 1]]);
        $item = ['item_id' => 'A', 'item_name' => 'Course', 'item_category' => 'B', 'price' => 49.0, 'quantity' => 1];
        $purchase = ['event' => 'purchase', 'event_id' => 'x', 'ecommerce' => [
            'transaction_id' => '9', 'currency' => 'EUR', 'value' => 49.0, 'items' => [$item],
        ]];
        $requests = server_tracker::visit_requests(
            'Title',
            ['page_type' => 'search'],
            [['event' => 'complete_course', 'event_id' => 'y', 'course_shortname' => 'A'], $purchase],
            ['keyword' => 'maths', 'category' => 'courses'],
            ['item' => $item, 'currency' => 'EUR'],
            200
        );
        $this->assertCount(3, $requests);
        $page = array_intersect_key($requests[0], array_flip(['action_name', 'dimension2', 'search', '_pks']));
        $this->assertEquals(['action_name' => 'Title', 'dimension2' => 'search', 'search' => 'maths', '_pks' => 'A'], $page);
        $event = [$requests[1]['e_c'], $requests[1]['e_n'], $requests[1]['dimension1']];
        $this->assertSame(['Learning', 'complete_course', 'A'], $event);
        $this->assertSame([0, '9', '[["A","Course","B",49,1]]'], [
            $requests[2]['idgoal'],
            $requests[2]['ec_id'],
            str_replace('49.0', '49', $requests[2]['ec_items']),
        ]);
        $this->assertSame('secret', $requests[0]['token_auth']);
        $this->assertArrayNotHasKey('consent', $requests[0]);
    }

    /**
     * A page and its events leave in one call.
     */
    public function test_bulk(): void {
        $this->configure(['token' => 'secret']);
        $this->matomo_answers(['status' => 'success']);
        $this->assertTrue(connection::track([['action_name' => 'Page & co'], ['e_n' => 'login']], 'Firefox'));
        $this->assertCount(1, $this->requests);
        $body = json_decode((string) $this->requests[0]['request']->getBody(), true);
        $this->assertSame('secret', $body['token_auth']);
        $this->assertCount(2, $body['requests']);
        parse_str(ltrim($body['requests'][0], '?'), $page);
        $this->assertSame(['Page & co', '3'], [$page['action_name'], $page['idsite']]);
    }

    /**
     * The address of the previous page may hold a secret.
     */
    public function test_referrer(): void {
        global $CFG;

        $_SERVER['HTTP_REFERER'] = $CFG->wwwroot . '/login/confirm.php?data=secret';
        $this->assertSame(
            $CFG->wwwroot . '/login/confirm.php',
            server_tracker::visit_requests('T', [], [], null, null, 200)[0]['urlref']
        );
        $_SERVER['HTTP_REFERER'] = 'https://www.example.org/?q=moodle';
        $this->assertSame(
            'https://www.example.org/?q=moodle',
            server_tracker::visit_requests('T', [], [], null, null, 200)[0]['urlref']
        );
        unset($_SERVER['HTTP_REFERER']);
    }

    /**
     * Moodle stops calling a Matomo that does not answer.
     */
    public function test_failures(): void {
        $this->matomo_answers(
            new \GuzzleHttp\Psr7\Response(400),
            new \GuzzleHttp\Psr7\Response(204),
            new \GuzzleHttp\Psr7\Response(500)
        );
        $this->assertFalse(connection::track([['action_name' => 'refused']], 'Firefox'));
        $this->assertTrue(connection::track([['action_name' => 'accepted']], 'Firefox'));
        $this->assertFalse(connection::track([['action_name' => 'broken']], 'Firefox'));
        $this->assertFalse(connection::track([['action_name' => 'not sent']], 'Firefox'));
        $this->assertCount(3, $this->requests);
        $this->assertSame(['accepted', '3'], [$this->sent(1)['action_name'], $this->sent(1)['idsite']]);
        $this->assertSame('Firefox', $this->requests[1]['request']->getHeaderLine('User-Agent'));
    }
}
