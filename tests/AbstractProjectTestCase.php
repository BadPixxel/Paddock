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

namespace BadPixxel\Paddock\Tests;

use BadPixxel\Paddock\Core\Loader\EnvLoader;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * Base Test Case for Paddock Project Harness Tests.
 *
 * Enforces a Deterministic Paddock Environment:
 * local .env & host /etc/paddock must not interfere with tests results.
 */
abstract class AbstractProjectTestCase extends KernelTestCase
{
    /**
     * Booted Kernel: Non-Nullable whatever the Symfony Version
     */
    protected static KernelInterface $bootedKernel;

    /**
     * {@inheritDoc}
     */
    protected function setUp(): void
    {
        self::$bootedKernel = self::bootKernel();
        //====================================================================//
        // Reset Env Loader & Force Project Configuration
        EnvLoader::reset();
        putenv("PADDOCK_CONFIG");
        putenv("PADDOCK_DIR=".$this->getProjectDir());
        //====================================================================//
        // Disable Host System Dir (/etc/paddock) Interferences
        putenv("PADDOCK_ETC=".$this->getProjectDir()."/var/etc-paddock-disabled");
    }

    /**
     * {@inheritDoc}
     */
    protected function tearDown(): void
    {
        EnvLoader::reset();
        putenv("PADDOCK_ETC");

        parent::tearDown();
    }

    /**
     * Get Paddock Project Root Directory
     */
    protected function getProjectDir(): string
    {
        return dirname(__DIR__);
    }
}
