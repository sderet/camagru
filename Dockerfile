FROM php:8.0-apache
COPY src/ /var/www/html/

RUN a2enmod rewrite

# libpng, libwebp-dev, libgd serve for installing GD and doing image manipulation
RUN apt-get update -y && apt-get install -y libpng-dev libwebp-dev libgd-dev 
#&& apt-get upgrade -y
RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-webp=/usr/include/ && docker-php-ext-install gd

RUN docker-php-ext-install pdo pdo_mysql
RUN echo 'extension=php_pdo_mysql.dll' > /usr/local/etc/php/php.ini

# For using mailhog to send emails
RUN apt-get install --no-install-recommends --assume-yes --quiet ca-certificates curl git && rm -rf /var/lib/apt/lists/*
RUN curl -Lsf 'https://storage.googleapis.com/golang/go1.8.3.linux-amd64.tar.gz' | tar -C '/usr/local' -xvzf -
ENV PATH /usr/local/go/bin:$PATH
RUN go get github.com/mailhog/mhsendmail
RUN cp /root/go/bin/mhsendmail /usr/bin/mhsendmail
RUN echo 'sendmail_path = /usr/bin/mhsendmail --smtp-addr mailhog:1025' > /usr/local/etc/php/php.ini

RUN mkdir /var/www/html/userimg
RUN chown www-data:www-data -R /var/www/html/userimg
RUN chmod 0700 -R /var/www/html/userimg

# Set servername to remove warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf