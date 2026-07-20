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

namespace BadPixxel\Paddock\Tests\Integration;

use BadPixxel\Paddock\Core\Services\TracksManager;
use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;

/**
 * Integration Tests for Project Harness Tracks Definitions
 */
class Int02TracksTest extends AbstractProjectTestCase
{
    /**
     * Test All Harness Tracks are Available from Tracks Manager
     */
    public function testHarnessTracksAreAvailable(): void
    {
        /** @var TracksManager $manager */
        $manager = self::getContainer()->get(TracksManager::class);
        $tracks = $manager->getAll();
        Assert::assertNotEmpty($tracks);

        foreach (array("project-php", "project-mysql", "project-mongodb") as $trackCode) {
            $track = $manager->getByCode($trackCode);
            Assert::assertSame($trackCode, $track->getCode());
            Assert::assertNotEmpty($track->getDescription());
        }
    }
}
