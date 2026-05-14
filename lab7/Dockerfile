FROM php:8.2-fpm

RUN apt-get update && apt-get install -y git unzip curl \
    && docker-php-ext-install sockets \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer

COPY composer.json /var/www/html/
RUN composer install --no-interaction --prefer-dist \
    && cp -a /var/www/html/vendor /opt/vendor

COPY ./www /var/www/html

CMD ["php-fpm"]
