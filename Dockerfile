FROM php:8.2-apache

# Cài đặt thư viện hệ thống và các PHP extension cần thiết cho TranLoc SPA
RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libwebp-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd \
    && if ! php -m | grep -qi '^mbstring$'; then docker-php-ext-install -j"$(nproc)" mbstring; fi \
    && rm -rf /var/lib/apt/lists/*

# Bật mod_rewrite & mod_headers cho Apache (.htaccess + reverse proxy headers)
RUN a2enmod rewrite headers

# Nạp cấu hình Apache VirtualHost, PHP và entrypoint script
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php-prod.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

# Sao chép mã nguồn ứng dụng (loại trừ .env, .git, scratch, docs qua .dockerignore)
WORKDIR /var/www/html
COPY . /var/www/html/

# Đảm bảo thư mục lưu trữ runtime tồn tại và có quyền ghi cho www-data
RUN mkdir -p \
        /var/www/html/storage/logs \
        /var/www/html/public/uploads/avatars \
        /var/www/html/public/uploads/products \
        /var/www/html/public/uploads/services \
        /var/www/html/public/uploads/service_categories \
        /var/www/html/public/uploads/payments \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads \
    && chmod -R 775 /var/www/html/storage /var/www/html/public/uploads

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
