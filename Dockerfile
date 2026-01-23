FROM php:8.4-fpm

ARG user
ARG uid

# System deps
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libicu-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-configure intl \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        exif \
        intl \
        pcntl \
        bcmath \
        gd \
        zip

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN ln -s /usr/bin/composer /usr/bin/c

# User
RUN useradd -u $uid -ms /bin/bash $user \
    && usermod -aG www-data $user

# Home + permissions
ENV HOME=/home/$user
RUN mkdir -p $HOME/.composer \
    && chown -R $user:$user $HOME

# App directory
WORKDIR /var/www

# Ensure correct ownership INSIDE image
RUN chown -R $user:$user /var/www

USER $user
