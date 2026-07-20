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

use BadPixxel\Paddock\Core\Services\ConfigurationManager;
use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;

/**
 * Integration Tests for Project Configuration Loading
 */
class Int01ConfigurationTest extends AbstractProjectTestCase
{
    /**
     * Test Project Configuration is Resolved to Root paddock.yml
     */
    public function testConfigurationPathIsProjectFile(): void
    {
        Assert::assertSame(
            $this->getProjectDir()."/paddock.yml",
            $this->getManager()->getConfigPath()
        );
    }

    /**
     * Test Project Harness Tracks are Loaded
     */
    public function testHarnessTracksAreLoaded(): void
    {
        $manager = $this->getManager();
        $configuration = $manager->loadFromPath();
        Assert::assertArrayHasKey("tracks", $configuration);
        //====================================================================//
        // All Harness Tracks are Defined
        foreach (array("project-php", "project-mysql", "project-mongodb") as $track) {
            Assert::assertArrayHasKey($track, $configuration["tracks"]);
        }
        //====================================================================//
        // Loaded Sources are Tracked
        $sources = $manager->getLoadedSources();
        Assert::assertArrayHasKey($this->getProjectDir()."/paddock.yml", $sources);
        Assert::assertTrue($sources[$this->getProjectDir()."/paddock.yml"]);
    }

    /**
     * Get Configuration Manager from Container
     */
    private function getManager(): ConfigurationManager
    {
        $manager = self::getContainer()->get(ConfigurationManager::class);
        Assert::assertInstanceOf(ConfigurationManager::class, $manager);

        return $manager;
    }
}
