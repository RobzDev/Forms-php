FROM php:8.2-fpm

# Instala extensiones de MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli

# Copia el código fuente PHP al directorio de trabajo
COPY src/ /var/www/html/

# Otorga permisos al usuario interno de PHP (www-data)
RUN chown -R www-data:www-data /var/www/html/