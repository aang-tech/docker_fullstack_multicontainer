FROM php:8.2-apache

# Install PostgreSQL client headers and PHP extensions
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql && docker-php-ext-install pgsql


# Copy application files to Apache document root
#copy all files from public to /var/www/html
COPY public/ /var/www/html/

#copy all backend
RUN mkdir api
COPY public/ /var/www/html/
COPY application/ /var/www/html/api
COPY api/ /var/www/html/api

