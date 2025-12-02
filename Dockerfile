FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Устанавливаем Composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && php -r "unlink('composer-setup.php');"

COPY app/composer.json ./

RUN composer install --no-interaction --no-progress --prefer-dist

COPY app/ .

RUN composer dump-autoload --optimize

CMD ["./vendor/bin/phpunit", "--configuration", "phpunit.xml"]
