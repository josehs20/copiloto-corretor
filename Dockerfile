FROM php:8.4-fpm-alpine

WORKDIR /var/www/html

# Dependências do sistema
RUN apk add --no-cache \
    nginx \
    git \
    curl \
    libpq \
    libzip-dev \
    sqlite-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    oniguruma-dev \
    zlib-dev \
    autoconf \
    g++ \
    make

# Configuração do GD (OBRIGATÓRIO)
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

# Instala extensões PHP
RUN docker-php-ext-install -j$(nproc) \
    pdo_sqlite \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    intl \
    zip

# Redis (PHP extension)
RUN pecl install redis \
    && docker-php-ext-enable redis

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Limpeza
RUN apk del autoconf g++ make \
    && rm -rf /var/cache/apk/*

# Permissões
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000

CMD ["php-fpm"]