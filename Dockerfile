FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && a2enmod headers
WORKDIR /var/www/html
COPY . /var/www/html
RUN printf '%s\n' '<DirectoryMatch "^/var/www/html/(config|includes|database|scripts|tests|docs|\.git|\.github)(/|$)">' 'Require all denied' '</DirectoryMatch>' '<FilesMatch "^\.|\.(sql|md|txt|yml|yaml)$">' 'Require all denied' '</FilesMatch>' > /etc/apache2/conf-available/encuestas.conf && a2enconf encuestas
