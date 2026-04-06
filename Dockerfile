FROM php:8.1-apache

RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

WORKDIR /var/www/html
COPY . /var/www/html/

COPY apache.conf /etc/apache2/sites-available/000-default.conf

RUN mkdir -p /var/www/html/src \
    && chown -R www-data:www-data /var/www/html/src \
    && chmod 755 /var/www/html/src

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
