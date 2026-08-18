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
# Paddock Binary Builder Image
#
# Embeds Everything Needed to Assemble the Standalone Binary:
#  - micro.sfx    Static Php Micro Runtime (pre-compiled via static-php-cli)
#  - box          Phar Compiler
#  - composer     Dependencies Manager
#
# Rebuild ONLY when PHP_VERSION or EXTENSIONS change:
#  $ make builder
################################################################################

################################################################################
# Stage 1: Compile Static Php Micro Runtime via static-php-cli
################################################################################
FROM debian:bookworm AS spc

ARG PHP_VERSION=8.5
ARG EXTENSIONS="ctype,curl,dom,fileinfo,filter,iconv,mbstring,mongodb,mysqlnd,openssl,pcntl,pdo,pdo_mysql,phar,posix,redis,session,simplexml,sockets,tokenizer,xml,xmlreader,xmlwriter,zip,zlib"

RUN apt-get update -qq \
    && apt-get install -y -qq sudo curl xz-utils autoconf automake autopoint \
        bison bzip2 flex re2c cmake gcc g++ make libtool pkg-config git patch unzip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /build
RUN curl -fsSL -o spc "https://dl.static-php.dev/static-php-cli/spc-bin/nightly/spc-linux-x86_64" \
    && chmod +x spc

RUN ./spc doctor --auto-fix \
    && ./spc download --with-php="$PHP_VERSION" --for-extensions="$EXTENSIONS" \
    && ./spc build "$EXTENSIONS" --build-micro

################################################################################
# Stage 2: Lightweight Builder (Php Cli + Composer + Box + Micro Runtime)
################################################################################
FROM composer:2

ARG BOX_VERSION=4.7.0

COPY --from=spc /build/buildroot/bin/micro.sfx /opt/paddock/micro.sfx

RUN curl -fsSL -o /usr/local/bin/box \
        "https://github.com/box-project/box/releases/download/${BOX_VERSION}/box.phar" \
    && chmod +x /usr/local/bin/box

COPY build-binary.sh /usr/local/bin/build-binary
RUN chmod +x /usr/local/bin/build-binary

WORKDIR /paddock
CMD [ "build-binary" ]
