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

use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;

/**
 * Unit Tests for Project Kernel Boot & Bundles Registration
 */
class Unit01KernelTest extends AbstractProjectTestCase
{
    /**
     * Always Registered Bundles
     *
     * @var string[]
     */
    const CORE_BUNDLES = array(
        "FrameworkBundle",
        "PaddockCoreBundle",
        "PaddockProjectBundle",
        "PaddockBackupBundle",
        "PaddockPhpBundle",
        "PaddockShellBundle",
        "PaddockNrpeBundle",
        "PaddockSentryBundle",
        "PaddockSeoBundle",
    );

    /**
     * Test Kernel Boots & Project Dir is Detected
     */
    public function testKernelBoots(): void
    {
        Assert::assertSame("test", self::$bootedKernel->getEnvironment());
        Assert::assertSame($this->getProjectDir(), self::$bootedKernel->getProjectDir());
    }

    /**
     * Test All Paddock Bundles are Registered
     */
    public function testAllBundlesAreRegistered(): void
    {
        $bundles = array_keys(self::$bootedKernel->getBundles());
        //====================================================================//
        // Core Bundles are Always Registered
        foreach (self::CORE_BUNDLES as $bundle) {
            Assert::assertContains($bundle, $bundles);
        }
        //====================================================================//
        // MySql Bundles: Registered when pdo_mysql Extension is Loaded
        Assert::assertSame(
            extension_loaded("pdo_mysql"),
            in_array("PaddockMySqlBundle", $bundles, true)
        );
        Assert::assertSame(
            extension_loaded("pdo_mysql"),
            in_array("DoctrineBundle", $bundles, true)
        );
        //====================================================================//
        // MongoDb Bundles: Registered when mongodb Extension is Loaded
        Assert::assertSame(
            extension_loaded("mongodb"),
            in_array("PaddockMongoDbBundle", $bundles, true)
        );
        Assert::assertSame(
            extension_loaded("mongodb"),
            in_array("DoctrineMongoDBBundle", $bundles, true)
        );
    }
}
