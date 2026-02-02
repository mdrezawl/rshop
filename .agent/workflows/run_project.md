---
description: Run Laravel Project Development Server
---

1. Ensure Composer dependencies are installed.
   ```bash
   composer install
   ```

2. Copy the example environment file and generate an application key.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Run database migrations (optional, if needed).
   ```bash
   php artisan migrate
   ```

4. Start the development server.
   // turbo
   ```bash
   php artisan serve
   ```
