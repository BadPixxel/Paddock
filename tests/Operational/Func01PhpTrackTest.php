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
 * Operational Tests for PHP Runtime Harness Track.
 *
 * No External Service Required: must be Green Everywhere.
 */
class Func01PhpTrackTest extends AbstractProjectTestCase
{
    use TracksAssertionsTrait;

    /**
     * Test PHP Runtime Track Executes without Warnings nor Errors
     */
    public function testPhpTrackIsOk(): void
    {
        $results = $this->assertTrackIsOk("project-php");
        Assert::assertNotEmpty($results, "Track project-php has no Rules Results");
    }
}
