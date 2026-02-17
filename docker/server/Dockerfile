FROM php:8.4-apache

RUN apt-get update \
  && apt-get install -y unzip build-essential libzip-dev libpng-dev libsass-dev git curl wget openssh-client gnupg --no-install-recommends \
  && apt-get clean

RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - && \
 apt-get install -y nodejs

# Add Yarn APT repository key without apt-key (deprecated/removed)
RUN curl -fsSL https://dl.yarnpkg.com/debian/pubkey.gpg | gpg --dearmor -o /usr/share/keyrings/yarn-archive-keyring.gpg
RUN echo "deb [signed-by=/usr/share/keyrings/yarn-archive-keyring.gpg] https://dl.yarnpkg.com/debian/ stable main" | tee /etc/apt/sources.list.d/yarn.list
RUN apt-get update && apt-get install -y yarn

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# forward request and error logs to docker log collector
RUN ln -sf /proc/self/fd/1 /var/log/apache2/access.log && \
    ln -sf /proc/self/fd/1 /var/log/apache2/error.log

# rewrite
RUN a2enmod rewrite
RUN a2enmod headers

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo pdo_mysql bcmath zip intl opcache soap amqp

COPY --from=composer:2.4.2 /usr/bin/composer /usr/local/bin/composer

RUN echo 'deb [trusted=yes] https://repo.symfony.com/apt/ /' | tee /etc/apt/sources.list.d/symfony-cli.list
RUN apt update
RUN apt install symfony-cli

RUN rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
