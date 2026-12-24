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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The Azure clients report a blob that is already gone as deleted, and any other failure as a failure.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(azure\client::class)]
#[CoversClass(azure_blob_storage\client::class)]
final class azure_delete_test extends \basic_testcase {
    /**
     * A stand-in for either Azure library, whose deletion fails with an HTTP status, or succeeds.
     *
     * @param int $status HTTP status of the failure, 0 for none.
     * @return object
     */
    private static function library(int $status): object {
        return new class ($status) {
            /**
             * Constructor.
             *
             * @param int $status
             */
            public function __construct(
                /** @var int HTTP status of the failure, 0 for none. */
                private int $status
            ) {
            }

            /**
             * The deprecated library's call.
             *
             * @param string $container
             * @param string $blob
             * @return void
             */
            public function deleteblob($container, $blob) {
                $this->wait();
            }

            /**
             * The local_azureblobstorage call; the promise is this object.
             *
             * @param string $key
             * @return object
             */
            public function delete_blob_async(string $key): object {
                return $this;
            }

            /**
             * Fails with the status as the exception's code, as both libraries do.
             *
             * @return void
             */
            public function wait(): void {
                if ($this->status) {
                    throw new \RuntimeException('HTTP ' . $this->status, $this->status);
                }
            }
        };
    }

    /**
     * A client around the stand-in.
     *
     * @param string $class
     * @param string $property
     * @param int $status
     * @return object_client
     */
    private function client(string $class, string $property, int $status): object_client {
        $library = self::library($status);
        if ($property === 'api' && !class_exists('local_azureblobstorage\api')) {
            class_alias(get_class($library), 'local_azureblobstorage\api');
        }
        if ($property === 'api' && !is_a($library, 'local_azureblobstorage\api')) {
            $this->markTestSkipped('The real local_azureblobstorage is installed: its API cannot be replaced.');
        }
        $client = (new \ReflectionClass($class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty($class, $property))->setValue($client, $library);
        return $client;
    }

    /**
     * Deleted, already gone, and refused.
     *
     * @param string $class
     * @param string $property
     */
    #[DataProvider('client_provider')]
    public function test_delete_file(string $class, string $property): void {
        $path = 'azure://ab/cd/abcdef';
        $this->assertTrue($this->client($class, $property, 0)->delete_file($path));
        $this->assertTrue($this->client($class, $property, 404)->delete_file($path));

        $this->expectExceptionMessage('HTTP 503');
        $this->client($class, $property, 503)->delete_file($path);
    }

    /**
     * Both clients and the property that holds their library.
     *
     * @return array
     */
    public static function client_provider(): array {
        return [
            'azure_blob_storage' => [azure_blob_storage\client::class, 'api'],
            'azure (deprecated)' => [azure\client::class, 'client'],
        ];
    }
}
