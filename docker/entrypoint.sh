#!/usr/bin/env sh
set -eu

PORT="${PORT:-10000}"

# Cấu hình Apache lắng nghe đúng cổng $PORT được Render cấp phát
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Đảm bảo các thư mục ghi log và upload tồn tại và có quyền ghi
mkdir -p \
    /var/www/html/storage/logs \
    /var/www/html/public/uploads/avatars \
    /var/www/html/public/uploads/products \
    /var/www/html/public/uploads/services \
    /var/www/html/public/uploads/service_categories \
    /var/www/html/public/uploads/payments

# Chặn thực thi script PHP bên trong thư mục uploads
if [ ! -f /var/www/html/public/uploads/.htaccess ]; then
    cat > /var/www/html/public/uploads/.htaccess <<'EOF'
<FilesMatch "\.(php|phtml|phar|cgi|pl|py|sh)$">
    Require all denied
</FilesMatch>
EOF
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads
chmod -R 775 /var/www/html/storage /var/www/html/public/uploads

exec apache2-foreground
