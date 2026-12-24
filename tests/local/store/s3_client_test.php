<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace tool_objectfs\local\store;

use Aws\CommandInterface;
use Aws\MockHandler;
use Aws\Result;
use Aws\S3\Exception\S3Exception;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use tool_objectfs\local\manager;
use tool_objectfs\local\store\s3\client;

/**
 * What the S3 client tells apart about an object, and how long it waits, against the SDK's MockHandler: no network.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(client::class)]
#[CoversClass(digitalocean\client::class)]
final class s3_client_test extends \advanced_testcase {
    /** @var string A content hash used as object key. */
    private const HASH = 'abcdef0123456789abcdef0123456789abcdef01';

    /** @var CommandInterface[] Commands the mock handler received, in order. */
    private array $commands = [];

    /**
     * The configuration of the stores of the S3 family.
     *
     * @return \stdClass
     */
    private static function config(): \stdClass {
        $config = manager::get_objectfs_config();
        $config->s3_key = $config->do_key = $config->gcs_hmac_key = 'key';
        $config->s3_secret = $config->do_secret = $config->gcs_hmac_secret = 'secret';
        $config->s3_bucket = $config->do_space = $config->gcs_bucket = 'moodle-files';
        return $config;
    }

    /**
     * The SDK client inside a store client.
     *
     * @param client $client
     * @return \Aws\S3\S3Client
     */
    private static function sdk_of(client $client): \Aws\S3\S3Client {
        return (new \ReflectionProperty(client::class, 'client'))->getValue($client);
    }

    /**
     * A client whose SDK answers from a list.
     *
     * @param array $answers HTTP status codes; 0 is a connection that failed.
     * @return client
     */
    private function mocked_client(array $answers): client {
        $mock = new MockHandler();
        foreach ($answers as $status) {
            $mock->append(function (CommandInterface $command) use ($status) {
                $this->commands[] = $command;
                if ($status === 200 || $status === 204) {
                    return new Result([]);
                }
                $context = $status === 0 ? ['connection_error' => true] : ['response' => new Response($status)];
                return new S3Exception("HTTP $status", $command, $context);
            });
        }
        $client = new client(self::config());
        self::sdk_of($client)->getHandlerList()->setHandler($mock);
        return $client;
    }

    /**
     * Only a 404 from a bucket that exists says that the object is absent.
     */
    public function test_object_exists_tells_absent_from_there(): void {
        $this->assertTrue($this->mocked_client([200])->object_exists(self::HASH));
        $this->assertSame('ab/cd/' . self::HASH, $this->commands[0]['Key']);

        // The bucket is asked about once, and a role that may not describe it is no obstacle.
        $client = $this->mocked_client([404, 403, 404]);
        $this->assertFalse($client->object_exists(self::HASH));
        $this->assertFalse($client->object_exists(self::HASH));
        $names = array_map(fn(CommandInterface $command): string => $command->getName(), $this->commands);
        $this->assertSame(['HeadObject', 'HeadObject', 'HeadBucket', 'HeadObject'], $names);
    }

    /**
     * Answers that say nothing about the object, each with what the store was asked.
     *
     * @return array
     */
    public static function no_answer_provider(): array {
        return [
            'store unavailable, asked twice' => [[503, 503], S3Exception::class],
            'connection failed, asked twice' => [[0, 0], S3Exception::class],
            'credentials refused' => [[403], access_denied_exception::class],
            'bucket missing' => [[404, 404], S3Exception::class],
            'store unavailable for the bucket' => [[404, 503, 503], S3Exception::class],
        ];
    }

    /**
     * Any other answer throws: the object is not reported absent.
     *
     * @param int[] $answers
     * @param string $exception
     */
    #[DataProvider('no_answer_provider')]
    public function test_object_exists_throws_without_an_answer(array $answers, string $exception): void {
        $client = $this->mocked_client($answers);
        try {
            $client->object_exists(self::HASH);
            $this->fail('The client must not decide.');
        } catch (\Exception $e) {
            $this->assertInstanceOf($exception, $e);
        }
        $this->assertCount(count($answers), $this->commands);
    }

    /**
     * A question about an object has a total time limit and one retry; web requests wait for it.
     */
    public function test_question_about_an_object_is_bounded(): void {
        $this->mocked_client([200])->object_exists(self::HASH);

        $this->assertSame(10, $this->commands[0]['@http']['timeout']);
        $this->assertSame(1, $this->commands[0]['@retries']);
    }

    /**
     * Every store of the S3 family limits the connection and a stalled read, and never the whole of a transfer.
     */
    public function test_requests_have_time_limits_but_transfers_no_total(): void {
        global $CFG;
        $this->resetAfterTest();
        $config = self::config();
        $CFG->proxytype = 'HTTP';
        $CFG->proxyhost = 'proxy.example.org';
        $stores = [client::class, digitalocean\client::class, gcs\client::class];
        foreach ($stores as $store) {
            foreach ([0, 1] as $useproxy) {
                $config->useproxy = $useproxy;
                $http = self::sdk_of(new $store($config))->getCommand('GetObject')['@http'];
                $this->assertSame(3, $http['connect_timeout'], $store);
                $this->assertSame(60, $http['read_timeout'], $store);
                $this->assertArrayNotHasKey('timeout', $http, $store);
                if ($store !== digitalocean\client::class) {
                    $this->assertSame($useproxy ? 'proxy.example.org' : null, $http['proxy'] ?? null, $store);
                }
            }
        }
    }

    /**
     * A deletion reports whether the store carried it out.
     */
    public function test_delete_file_reports_the_outcome(): void {
        $client = $this->mocked_client([204, 503, 503, 503, 503]);
        $client->register_stream_wrapper();
        $path = $client->get_fullpath_from_hash(self::HASH);

        $this->assertTrue($client->delete_file($path));
        $this->assertFalse(@$client->delete_file($path));
    }

    /**
     * Ranges are proxied when the setting is on and the file is not small.
     */
    public function test_proxies_range_requests(): void {
        $config = self::config();
        $config->proxyrangerequests = 1;
        $this->assertTrue((new client($config))->proxies_range_requests(client::MAX_TEMP_LIMIT));
        $this->assertFalse((new client($config))->proxies_range_requests(client::MAX_TEMP_LIMIT - 1));
        $config->proxyrangerequests = 0;
        $this->assertFalse((new client($config))->proxies_range_requests(client::MAX_TEMP_LIMIT));
    }
}
