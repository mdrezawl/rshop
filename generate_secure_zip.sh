#!/bin/bash
set -e

ZIP_NAME="rshop_v2_cpanel.zip"

echo "Step 1: Backing up current environment..."
if [ -f .env ]; then
    cp .env .env.backup
fi

echo "Step 2: Preparing .env for the ZIP (Installer Mode)..."
# Copy from example
cp .env.example .env

# Ensure APP_INSTALLED is false
if grep -q "APP_INSTALLED=" .env; then
    sed -i '' 's/APP_INSTALLED=.*/APP_INSTALLED=false/' .env
else
    echo "APP_INSTALLED=false" >> .env
fi

# Ensure APP_DEBUG is false for production
sed -i '' 's/APP_DEBUG=.*/APP_DEBUG=false/' .env || true

# Generate a fresh key if not present in example (usually isn't)
php artisan key:generate

echo "Step 3: Cleaning caches..."
php artisan optimize:clear || true
php artisan view:clear || true
php artisan route:clear || true
php artisan config:clear || true

echo "Step 4: Creating ZIP ($ZIP_NAME)..."
# We include vendor because cPanel users often don't have SSH/Composer
# We exclude sensitive files, dev tools, and installation locks

zip -qr "$ZIP_NAME" . \
    -x "*.DS_Store" \
    -x "node_modules/*" \
    -x ".git/*" \
    -x ".github/*" \
    -x ".idea/*" \
    -x ".vscode/*" \
    -x ".agent/*" \
    -x "storage/logs/*" \
    -x "storage/framework/cache/data/*" \
    -x "storage/framework/views/*" \
    -x "storage/framework/sessions/*" \
    -x "storage/app/installed" \
    -x "storage/installed" \
    -x "public/storage" \
    -x "generate_secure_zip.sh" \
    -x "prepare_for_cpanel.sh" \
    -x ".env.backup" \
    -x "rubbyn_secure_release.zip" \
    -x "rubbyn_v2_cpanel.zip" \
    -x "final.sql" \
    -x "fix_db.php" \
    -x "dump_schema.php" \
    -x "cookies.txt" \
    -x "products.csv" \
    -x "temp_page.json" \
    -x "temp_page_after.json" \
    -x "test_get_page.php" \
    -x "scratch/*" \
    -x "check_db.php"

echo "Step 5: Restoring local environment..."
if [ -f .env.backup ]; then
    mv .env.backup .env
fi

echo "--------------------------------------------------------"
echo "Done! Zip created: $ZIP_NAME"
echo "Installer is ready. Lock files were excluded."
echo "--------------------------------------------------------"
