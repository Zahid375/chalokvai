# MyDriver API - Laravel Backend

Professional driver booking and management system. This repository contains the core API and administration logic for the MyDriver platform.

## 🚀 Deployment Guide (cPanel)

This section provides the exact commands and configuration steps for running this project on a cPanel (shared hosting) environment.

### 1. Code Injection & Updates
Always ensure your working directory matches the intended branch (usually `main`).

```bash
# Pull latest code
git fetch --all && git reset --hard origin/main

# Install PHP dependencies (Production)
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
```

### 2. Initial Setup
Run these only during the first deployment or after major configuration changes.

```bash
# Generate the application key
php artisan key:generate

# Run database migrations
php artisan migrate --force

# Create storage link (ensure public accessibility)
php artisan storage:link
```

### 3. Application Optimization
To maximize performance on shared hosting, cache the framework files after every update.

```bash
# Clear existing cache
php artisan cache:clear

# Create fresh caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Background Tasks (Essential)
Laravel requires background processes to handle scheduling and queues.

#### **Cron Job for Scheduler**
Set this to run **Once Per Minute** in **cPanel > Cron Jobs**:
```bash
/usr/local/bin/php /home/<username>/path/to/project/artisan schedule:run >> /dev/null 2>&1
```

#### **Queue Workers**
If you cannot run persistent daemons, use this cron job to process background tasks (emails, notifications):
```bash
/usr/local/bin/php /home/<username>/path/to/project/artisan queue:work --time-limit=60
```

## 🛠 Maintenance & Debugging

Useful commands for managing the live environment.

```bash
# Toggle Maintenance Mode
php artisan down
php artisan up

# Check System Status
php artisan about

# Inspect Failed Jobs
php artisan queue:failed
php artisan queue:retry all

# View Application Logs
tail -n 50 storage/logs/laravel.log
```

## 💎 Bonus & Wallet Features

The system includes a robust driver bonus and wallet reconciliation logic.

```bash
# Bonus system maintenance
php artisan bonus:backfill --chunk=200
php artisan bonus:reconcile
```

## 🧪 Verification & Testing

Use `artisan tinker` for quick data validation:
```bash
# Example: Check driver wallet (Replace 3 with driver ID)
php artisan tinker --execute='echo json_encode(DB::table("driver_wallets")->where("driver_id",3)->first(), JSON_PRETTY_PRINT);'
```

---

## 👨‍💻 Development

### Key Folders
- `app/Http/Controllers`: Backend logic
- `resources/views`: Web templates (Blade)
- `public/assets/js`: Client-side logic (e.g., booking form)
- `routes/web.php`: Primary routing table

### Local Setup
```bash
# Start development environment
./vendor/bin/sail up -d
```

For more internal details, refer to [DRIVER_PORTAL_README.md](DRIVER_PORTAL_README.md).
