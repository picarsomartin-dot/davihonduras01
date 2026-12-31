FROM php:8.2-apache
RUN a2enmod rewrite headers \
 && docker-php-ext-install pdo_sqlite \
 && sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
COPY . /var/www/html/
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data
EXPOSE 8080