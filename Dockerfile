# Usar la imagen oficial de PHP 8.2 FPM
FROM php:8.2-fpm

# Instalar extensiones de base de datos (mysqli y pdo_mysql)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Opcional: Actualizar el sistema e instalar dependencias útiles
RUN apt-get update && apt-get upgrade -y