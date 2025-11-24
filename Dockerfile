FROM php:7.1-fpm

# Instalar dependências do sistema
RUN apt-get update && apt-get install -y \
    zip unzip git curl \
    libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring tokenizer xml gd

# Instalar Composer
COPY --from=composer:1.10 /usr/bin/composer /usr/bin/composer

# Definir diretório da aplicação
WORKDIR /var/www

# Ajustar permissões
RUN chown -R www-data:www-data /var/www
