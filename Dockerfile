FROM php:8.0-apache
COPY src/ /var/www/html/

RUN a2enmod rewrite

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
# RUN apt-get update && apt-get upgrade -y

RUN mkdir /var/www/html/userimg
RUN chown www-data:www-data -R /var/www/html/userimg
RUN chmod 0700 -R /var/www/html/userimg