#!/bin/bash

# Copy custom nginx configuration
cp /home/site/wwwroot/nginx-custom.conf /etc/nginx/sites-available/default
ln -sf /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

# Create storage link if not exists
if [ ! -L /home/site/wwwroot/public/storage ]; then
    cd /home/site/wwwroot && php artisan storage:link 2>/dev/null || true
fi

# Clear and cache config
cd /home/site/wwwroot
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Restart nginx to apply the new config
service nginx reload || nginx -s reload || true
