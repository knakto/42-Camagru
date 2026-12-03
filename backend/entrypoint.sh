#! /bin/sh

set -e


chown "www-data:www-data" -R /var/www/html/uploads

exec php-fpm
