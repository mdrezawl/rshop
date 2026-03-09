#!/bin/bash
set -e

echo "Backing up current .env..."
cp .env .env.local.bg-backup

echo "Ensuring .env.example is completely secure..."
sed -i '' 's/APP_DEBUG=true/APP_DEBUG=false/' .env.example || true

echo "Preparing secure .env for the installation ZIP..."
cp .env.example .env
php artisan key:generate

echo "Clearing cached configurations, routes, and views..."
php artisan optimize:clear || true
php artisan view:clear || true
php artisan route:clear || true
php artisan config:clear || true

echo "Zipping project (excluding all sensitive and development files)..."
zip -qr rubbyn_secure_release.zip . \
    -x "*.DS_Store" \
    -x "node_modules/*" \
    -x ".git/*" \
    -x ".github/*" \
    -x ".idea/*" \
    -x ".vscode/*" \
    -x "storage/logs/*" \
    -x "storage/framework/cache/data/*" \
    -x "storage/framework/views/*" \
    -x "storage/framework/sessions/*" \
    -x "generate_secure_zip.sh" \
    -x "make_release.sh" \
    -x "rubbyn_installation.zip" \
    -x "rubbyn_secure_release.zip" \
    -x "public/storage" \
    -x ".env.local.bg-backup"

echo "Restoring local environment..."
mv .env.local.bg-backup .env
touch storage/app/installed || true
touch storage/installed || true

echo "Security sweep and packaging complete! Zip created as rubbyn_secure_release.zip"
