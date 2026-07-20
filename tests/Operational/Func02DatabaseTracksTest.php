<?php

/*
 *  Copyright (C) BadPixxel <www.badpixxel.com>
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 *  For the full copyright and license information, please view the LICENSE
 *  file that was distributed with this source code.
 */

namespace BadPixxel\Paddock\Tests\Operational;

use BadPixxel\Paddock\Core\Phpunit\TracksAssertionsTrait;
use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;

/**
 * Operational Tests for Databases Harness Tracks.
 *
 * Requires Live MySql & MongoDb Servers (DATABASE_URL, MONGODB_URL):
 * use docker compose services, as in CI.
 */
class Func02DatabaseTracksTest extends AbstractProjectTestCase
{
    use TracksAssertionsTrait;

    /**
     * Test MySql Server Track Executes without Warnings nor Errors
     */
    public function testMySqlTrackIsOk(): void
    {
        if (!extension_loaded("pdo_mysql")) {
            Assert::markTestSkipped("PHP Extension pdo_mysql is not Loaded");
        }
        $results = $this->assertTrackIsOk("project-mysql");
        Assert::assertNotEmpty($results, "Track project-mysql has no Rules Results");
    }

    /**
     * Test MongoDb Server Track Executes without Warnings nor Errors
     */
    public function testMongoDbTrackIsOk(): void
    {
        if (!extension_loaded("mongodb")) {
            Assert::markTestSkipped("PHP Extension mongodb is not Loaded");
        }
        $results = $this->assertTrackIsOk("project-mongodb");
        Assert::assertNotEmpty($results, "Track project-mongodb has no Rules Results");
    }
}
