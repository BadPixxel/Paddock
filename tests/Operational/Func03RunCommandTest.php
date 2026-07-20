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

use BadPixxel\Paddock\Tests\AbstractProjectTestCase;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * Operational Tests for Paddock Run Command & Reports Generation
 */
class Func03RunCommandTest extends AbstractProjectTestCase
{
    /**
     * Test Run Command Executes PHP Track on Console Output
     */
    public function testRunCommandOnConsole(): void
    {
        $tester = $this->getCommandTester("paddock:run");
        $exitCode = $tester->execute(array(
            "track" => "project-php",
            "--process" => "0",
        ));
        Assert::assertSame(0, $exitCode, $tester->getDisplay());
    }

    /**
     * Test Run Command Writes JUnit Report to Output File
     */
    public function testRunCommandWritesJUnitReport(): void
    {
        $reportPath = $this->getProjectDir()."/var/test-paddock-junit.xml";
        if (is_file($reportPath)) {
            unlink($reportPath);
        }

        $tester = $this->getCommandTester("paddock:run");
        $exitCode = $tester->execute(
            array(
                "track" => "project-php",
                "--process" => "0",
                "--format" => "junit",
                "--option" => array($reportPath),
            ),
            array("verbosity" => 128)
        );
        Assert::assertSame(0, $exitCode, $tester->getDisplay());
        //====================================================================//
        // JUnit Report File is Generated & Populated
        Assert::assertFileExists($reportPath);
        $contents = (string) file_get_contents($reportPath);
        Assert::assertStringContainsString("<testsuite", $contents);
        Assert::assertStringContainsString("<testcase", $contents);
    }

    /**
     * Get Console Command Tester
     */
    private function getCommandTester(string $command): CommandTester
    {
        $application = new Application(self::$bootedKernel);

        return new CommandTester($application->find($command));
    }
}
