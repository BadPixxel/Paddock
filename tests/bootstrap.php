<?php

declare(strict_types=1);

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

require dirname(__DIR__).'/vendor/autoload.php';

//==============================================================================
// Register Symfony ErrorHandler before PHPUnit captures handler state
// @see https://github.com/symfony/symfony/issues/53812
//==============================================================================

use Symfony\Component\ErrorHandler\ErrorHandler;

ErrorHandler::register(null, false);
