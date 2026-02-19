# Базовый образ с PHP и необходимыми компонентами
FROM php:8.3-fpm

# Установка системных зависимостей
RUN apt-get update && \
    apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    netcat-traditional \
    libcurl4-openssl-dev

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка Node.js
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash -
RUN apt-get install -y nodejs

# Настраиваем права доступа
RUN chown -R www-data:www-data /var/www
USER www-data

WORKDIR /var/www

# копируем исходники
COPY . /var/www/

WORKDIR /var/www

# Устанавливаем PHP расширения
USER root
RUN docker-php-ext-install pdo pdo_mysql gd
USER www-data

ENTRYPOINT [".deploy_scripts/entrypoint.sh"]
