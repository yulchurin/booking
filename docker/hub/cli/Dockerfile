FROM php:8.4-cli

USER root

RUN apt-get update -y \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
            apt-utils \
            gnupg2 \
            nano \
            git \
            curl \
            libz-dev \
            libpq-dev \
            libjpeg-dev \
            libpng-dev \
            libfreetype6-dev \
            libzip-dev \
            libssl-dev \
            libwebp-dev \
            libxpm-dev \
            libmcrypt-dev \
            libmagickwand-dev \
            libonig-dev \
            jpegoptim \
            optipng \
            pngquant \
            gifsicle \
            ffmpeg \
            zip \
            unzip \
            imagemagick \
            postgresql-client \
            postgresql-client-common \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* \
    && rm /var/log/lastlog /var/log/faillog

RUN docker-php-ext-configure gd --prefix=/usr --with-jpeg --with-webp --with-xpm --with-freetype
RUN docker-php-ext-install gd && docker-php-ext-enable gd
RUN docker-php-ext-configure intl && docker-php-ext-install intl && docker-php-ext-enable intl

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions ds excimer pcntl sockets zip bcmath mbstring pdo pdo_pgsql pgsql igbinary redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY docker/hub/cli/app.ini /usr/local/etc/php/conf.d

RUN rm -rf /tmp/*

WORKDIR /var/www
