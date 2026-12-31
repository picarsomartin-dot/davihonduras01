FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends libsqlite3-dev \
 && rm -rf /var/lib/apt/lists/* \
 && a2enmod rewrite headers \
 && docker-php-ext-install pdo_sqlite
COPY . /var/www/html/
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data \
 && sed -i 's/\r$//' /var/www/html/start.sh && chmod +x /var/www/html/start.sh
WORKDIR /var/www/html
CMD ["bash", "/var/www/html/start.sh"]