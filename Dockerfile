FROM webdevops/php-nginx:8.3
RUN mkdir -p /app/common
RUN mkdir -p /app/console
RUN mkdir -p /app/webapp
RUN mkdir -p /app/data
RUN mkdir -p /app/www

ARG WEB_DOCUMENT_ROOT=/app/www
ENV WEB_DOCUMENT_ROOT=/app/www

COPY ./common /app/common
COPY ./console /app/console
COPY ./webapp /app/webapp
COPY ./www /app/www
COPY ./composer.json /app/composer.json
COPY ./composer.lock /app/composer.lock
COPY ./yii.php /app/yii.php
RUN composer install -d /app
RUN chown -R application:application /app
WORKDIR /app