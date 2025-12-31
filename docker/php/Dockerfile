FROM php:8.3-fpm

# Dépendances système
RUN apt-get update && apt-get install -y \
    git curl unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Dossier de travail
WORKDIR /var/www

# copie le dosiier de travail
COPY . /var/www

# Permissions Laravel
RUN chown -R www-data:www-data /var/www

# Installer les dépendances
RUN composer install --no-interaction --prefer-dist --optimize-autoloader
