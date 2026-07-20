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

namespace BadPixxel\Paddock\Tests\Core;

use BadPixxel\Paddock\Core\Services\CollectorsManager;
use BadPixxel\Paddock\Core\Services\FixersManager;
use BadPixxel\Paddock\Core\Services\RulesManager;
use BadPixxel\Paddock\Core\Services\TracksManager;
use BadPixxel\Paddock\Core\Services\TracksRunner;
use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\Console\Application;

/**
 * Unit Tests for Components Services Wiring.
 *
 * Guards against Silently Missing Services:
 * every Component must Expose its Collectors, Fixers & Commands.
 */
class Unit02ContainerTest extends AbstractProjectTestCase
{
    /**
     * Paddock Core Commands
     *
     * @var string[]
     */
    const CORE_COMMANDS = array(
        "paddock:collectors",
        "paddock:config",
        "paddock:export",
        "paddock:fixers",
        "paddock:rules",
        "paddock:run",
        "paddock:tracks",
    );

    /**
     * Paddock Backup Commands
     *
     * @var string[]
     */
    const BACKUP_COMMANDS = array(
        "paddock:backup",
        "paddock:backup:locations",
        "paddock:backup:sources",
        "paddock:backup:status",
    );

    /**
     * Test Paddock Core Public Services are Available
     */
    public function testCoreServicesAreAvailable(): void
    {
        foreach (array(
            CollectorsManager::class,
            FixersManager::class,
            RulesManager::class,
            TracksManager::class,
            TracksRunner::class,
        ) as $serviceClass) {
            Assert::assertInstanceOf(
                $serviceClass,
                self::getContainer()->get($serviceClass)
            );
        }
    }

    /**
     * Test Every Component Exposes its Collectors
     */
    public function testComponentsCollectorsAreRegistered(): void
    {
        /** @var CollectorsManager $manager */
        $manager = self::getContainer()->get(CollectorsManager::class);
        //====================================================================//
        // Collectors Expected from Every Registered Component
        $expected = array(
            "system-php-constant",
            "system-php-config",
            "system-php-env",
            "backup-status",
            "nrpe-status",
            "sentry-stats",
            "seo-url",
            "seo-route",
        );
        if (extension_loaded("pdo_mysql")) {
            $expected[] = "mysql-variable";
        }
        if (extension_loaded("mongodb")) {
            $expected[] = "mongodb-version";
        }
        foreach ($expected as $code) {
            Assert::assertArrayHasKey(
                $code,
                $manager->getAll(),
                sprintf("Collector %s is Missing: Component Services Wiring is Broken", $code)
            );
        }
    }

    /**
     * Test Core Fixers are Registered
     */
    public function testCoreFixersAreRegistered(): void
    {
        /** @var FixersManager $manager */
        $manager = self::getContainer()->get(FixersManager::class);
        foreach (array("equal", "gte", "lte") as $code) {
            Assert::assertTrue(
                $manager->has($code),
                sprintf("Fixer %s is Missing", $code)
            );
        }
    }

    /**
     * Test Every Component Exposes its Console Commands
     */
    public function testComponentsCommandsAreRegistered(): void
    {
        $application = new Application(self::$bootedKernel);
        $commands = array_keys($application->all());

        foreach (array_merge(self::CORE_COMMANDS, self::BACKUP_COMMANDS) as $command) {
            Assert::assertContains(
                $command,
                $commands,
                sprintf("Command %s is Missing: Component Services Wiring is Broken", $command)
            );
        }
    }
}
