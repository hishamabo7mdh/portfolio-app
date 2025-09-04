FROM php:8.3.21

# Update & install required packages
RUN apt-get update && apt-get install -y --no-install-recommends \
    openssl \
    zip \
    unzip \
    git \
    curl \
    libpq-dev \
    libcurl4 \
    libcurl4-openssl-dev \
    zlib1g-dev \
    libzip-dev \
    libbz2-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    build-essential \
    locales \
    apt-utils \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install PostgreSQL extensions
RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pdo pdo_pgsql pgsql

# Expose port
EXPOSE 8000

# Default command
CMD php artisan serve --host=0.0.0.0 --port=8000