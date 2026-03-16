FROM php:8.2-cli

# Install dependencies (git/zip needed for composer)
RUN apt-get update && apt-get install -y git zip unzip \
    && docker-php-ext-install pdo pdo_mysql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy all files
COPY . .

# Install PHP dependencies
RUN composer install

# Expose port 8000
EXPOSE 8000

# Run PHP built-in server targeting index.php
CMD ["php", "-S", "0.0.0.0:8000", "index.php"]
