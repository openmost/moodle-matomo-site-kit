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

namespace local_matomositekit\tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use local_matomositekit\client_factory;
use local_matomositekit\event_queue;

/**
 * Base of the tests, with settings and a Matomo that does not exist.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class matomo_testcase extends \advanced_testcase {
    /** @var array[] Requests sent to Matomo. */
    protected array $requests = [];

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->configure([
            'host' => 'https://matomo.example.com',
            'siteid' => 3,
            'containerid' => 'aBcD1234',
            'method' => 'tagmanager',
        ]);
    }

    /**
     * Changes settings of the plugin.
     *
     * @param array $settings
     */
    protected function configure(array $settings): void {
        foreach ($settings as $name => $value) {
            set_config($name, is_array($value) ? json_encode($value) : $value, 'local_matomositekit');
        }
    }

    /**
     * Prepares the answers of Matomo, in order.
     *
     * @param mixed ...$answers Arrays are sent as JSON, exceptions are thrown.
     */
    protected function matomo_answers(...$answers): void {
        $stack = HandlerStack::create(new MockHandler(array_map(
            static fn($answer) => is_array($answer) ? new Response(200, [], json_encode($answer)) : $answer,
            $answers
        )));
        $this->requests = [];
        $stack->push(Middleware::history($this->requests));
        $factory = new class ($stack) extends client_factory {
            /**
             * Constructor.
             *
             * @param HandlerStack $stack
             */
            public function __construct(
                /** @var HandlerStack */
                private HandlerStack $stack
            ) {
            }

            #[\Override]
            public function create(): \core\http_client {
                return new \core\http_client(['handler' => $this->stack]);
            }
        };
        \core\di::set(client_factory::class, $factory);
    }

    /**
     * Form parameters of a request sent to Matomo.
     *
     * @param int $index
     * @return array
     */
    protected function sent(int $index = 0): array {
        parse_str((string) $this->requests[$index]['request']->getBody(), $parameters);
        return $parameters;
    }

    /**
     * Creates a page of Moodle.
     *
     * @param string $path
     * @param string $type
     * @param \stdClass|null $course
     * @param \cm_info|null $cm
     * @return \moodle_page
     */
    protected function page(string $path, string $type, ?\stdClass $course = null, ?\cm_info $cm = null): \moodle_page {
        $page = new \moodle_page();
        $course ??= get_site();
        if ($cm) {
            $page->set_cm($cm, $course);
        } else {
            $page->set_course($course);
        }
        $page->set_url($path);
        $page->set_pagetype($type);
        $page->set_title('A page');
        return $page;
    }

    /**
     * Names of the waiting events of the current user.
     *
     * @return string[]
     */
    protected function waiting(): array {
        return array_column(event_queue::pop(), 'event');
    }
}
