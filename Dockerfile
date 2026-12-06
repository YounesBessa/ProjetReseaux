# OnRunTime (ProjetReseaux) - PHP 8.4 + Apache image used by compose.demo.yaml
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress

FROM php:8.6-apache
RUN docker-php-ext-install pdo_mysql \
    && a2enmod headers \
    && { \
        echo 'expose_php = Off'; \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'error_log = /dev/stderr'; \
    } > /usr/local/etc/php/conf.d/app.ini \
    && { \
        echo '<Directory /var/www/html>'; \
        echo '    AllowOverride All'; \
        echo '</Directory>'; \
        echo 'Header always set X-Content-Type-Options "nosniff"'; \
        echo 'Header always set X-Frame-Options "SAMEORIGIN"'; \
        echo 'Header always set Referrer-Policy "same-origin"'; \
    } > /etc/apache2/conf-enabled/app.conf
WORKDIR /var/www/html
COPY --from=vendor /app/vendor ./vendor
COPY . .
