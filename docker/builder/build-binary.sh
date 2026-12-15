#!/bin/sh
################################################################################
#
# Copyright (C) BadPixxel <www.badpixxel.com>
#
# This program is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
#
# For the full copyright and license information, please view the LICENSE
# file that was distributed with this source code.
#
################################################################################

################################################################################
# Assemble Paddock Standalone Binary (runs INSIDE the builder image)
#
#   phar (box) + micro.sfx => dist/paddock
#
# Expects the Project mounted on /paddock (see `make binary`)
################################################################################

set -e

################################################################################
# Builder Php has no Database Extensions: Real Runtime is the Micro Sfx.
# Plugins & Scripts are Disabled: Flex must never Touch the Project Files here.
COMPOSER_FLAGS="--prefer-dist --no-interaction --no-progress --quiet --no-plugins --no-scripts --ignore-platform-req=ext-mongodb --ignore-platform-req=ext-pdo_mysql --ignore-platform-req=ext-redis"
# Wildcard: mounted project AND vendor packages installed from source (dev versions)
git config --global --add safe.directory '*' 2>/dev/null || true

################################################################################
# Build Application Phar (No Dev Dependencies)
# shellcheck disable=SC2086
composer install $COMPOSER_FLAGS --no-dev --optimize-autoloader
mkdir -p dist
php -d phar.readonly=0 /usr/local/bin/box compile

################################################################################
# Assemble Standalone Binary
cat /opt/paddock/micro.sfx dist/paddock.phar > dist/paddock
chmod +x dist/paddock

################################################################################
# Restore Dev Dependencies
# shellcheck disable=SC2086
composer install $COMPOSER_FLAGS

ls -lh dist/paddock
