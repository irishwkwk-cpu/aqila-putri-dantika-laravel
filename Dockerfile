FROM php:8.2-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev \
    libzip-dev \
    libonig-dev \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_sqlite mbstring zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy composer files first (better layer caching)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --optimize-autoloader

# Copy the rest of the app
COPY . .

# Finish composer install (runs artisan-dependent scripts now that app code exists)
RUN composer dump-autoload --optimize

# Install JS deps and build frontend assets
RUN npm ci && npm run build

# Prepare SQLite database file + storage permissions
RUN mkdir -p database && touch database/database.sqlite \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 8080

# Run migrations then start the server on Render's assigned $PORT
CMD php artisan config:clear && \
    php artisan migrate --force && \
    php artisan serve --host 0.0.0.0 --port ${PORT:-8080}
