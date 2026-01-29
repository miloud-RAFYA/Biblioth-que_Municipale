FROM php:8.2-fpm

# Installer outils système
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev

# Installer extensions PHP
RUN docker-php-ext-install pdo pdo_mysql mbstring bcmath gd

# Installer Node.js + npm (OBLIGATOIRE pour Breeze / Tailwind)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs


# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Dossier de travail
WORKDIR /var/www
