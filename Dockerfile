FROM php:8.0-apache
COPY src/ /var/www/html/

RUN a2enmod rewrite

# libpng, libwebp-dev, libgd serve for installing GD and doing image manipulation
RUN apt-get update -y && apt-get install -y libpng-dev libwebp-dev libgd-dev 
#&& apt-get upgrade -y

RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-webp=/usr/include/ && docker-php-ext-install gd

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

RUN mkdir /var/www/html/userimg
RUN chown www-data:www-data -R /var/www/html/userimg
RUN chmod 0700 -R /var/www/html/userimg