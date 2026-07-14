FROM php:8.2-apache

# Instalar dependencias del sistema y herramientas de compresión/descarga
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configurar e instalar extensiones de PHP necesarias
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql zip

# Habilitar el módulo rewrite de Apache para posibles reescrituras de URLs (.htaccess)
RUN a2enmod rewrite

# Copiar el código fuente de la aplicación al contenedor
COPY . /var/www/html/

# Asegurar que las carpetas de subida de archivos existan y tengan los permisos correctos
RUN mkdir -p /var/www/html/uploads/certificados /var/www/html/uploads/comprobantes \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

# Exponer el puerto 80 estándar
EXPOSE 80
