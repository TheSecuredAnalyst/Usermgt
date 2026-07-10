# Deployment Guide — FOTA Visitation System

## 1. Prerequisites

- PHP 8.3+ with extensions: `pdo_mysql`, `mbstring`, `gd` or `imagick` (for dompdf), `sqlite3` (dev/test only)
- MySQL 8.0+
- Composer 2.x
- Node.js 18+ / npm (for building Tailwind/Vite assets)
- A process supervisor (Supervisor) for the queue worker
- Cron access for the Laravel scheduler

## 2. Cloning & Installing

```bash
git clone <repo-url> visitation && cd visitation
composer install --no-dev --optimize-autoloader
npm ci
```

## 3. Environment Configuration

Copy `.env.example` to `.env` and fill in:

```bash
cp .env.example .env
php artisan key:generate
```

**Database** — create a dedicated database and a least-privilege user for production (do not reuse a shared root account):

```sql
CREATE DATABASE fota_visitation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'fota_visitation'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON fota_visitation.* TO 'fota_visitation'@'localhost';
FLUSH PRIVILEGES;
```

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fota_visitation
DB_USERNAME=fota_visitation
DB_PASSWORD=choose-a-strong-password
```

**Queue** — database-backed queue, no Redis required:

```env
QUEUE_CONNECTION=database
```

**Mail** — the app ships with `MAIL_MAILER=log` (writes emails to `storage/logs/laravel.log` instead of sending). Swap in real credentials when ready:

```env
# SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@fota.church"
MAIL_FROM_NAME="FOTA Visitation"

# Mailgun (alternative)
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.fota.church
MAILGUN_SECRET=your-mailgun-secret

# SendGrid (alternative, via SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
```

**Church office recipients** — comma-separated list that receives escalation and weekly/monthly/yearly summary emails:

```env
FOTA_OFFICE_EMAILS=office@fota.church,pastor@fota.church
```

## 4. Database Setup

```bash
php artisan migrate --force
```

For a fresh demo/staging environment with sample data (admin + 5 officers + 40 visitors spread across every status):

```bash
php artisan migrate:fresh --seed
```

**Do not** run `--seed` against a live production database after go-live — it inserts demo accounts and fictitious visitors.

Seeded demo login: `admin@fota.church` / `password` (change immediately in any non-local environment).

## 5. Building Frontend Assets

```bash
npm run build
```

Re-run this after pulling changes that touch `resources/css` or `resources/js`, or any Blade view (Tailwind scans Blade files for class names).

## 6. Queue Worker (Supervisor)

Create `/etc/supervisor/conf.d/fota-visitation-worker.conf`:

```ini
[program:fota-visitation-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/visitation/artisan queue:work database --tries=3 --sleep=3
autostart=true
autorestart=true
numprocs=1
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/visitation/storage/logs/worker.log
stopwaitsecs=3600
```

Then:

```bash
supervisorctl reread
supervisorctl update
supervisorctl start fota-visitation-worker:*
```

## 7. Scheduler (Cron)

Add a single crontab entry for the web server user (e.g. `www-data`):

```
* * * * * cd /var/www/visitation && php artisan schedule:run >> /dev/null 2>&1
```

This drives all 5 registered jobs (`visitation:send-daily-reminders`, `visitation:escalate-pending-visitors`, and the weekly/monthly/yearly summary commands) — see `routes/console.php` for their schedules. Verify with:

```bash
php artisan schedule:list
```

## 8. Storage & Permissions

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

`storage/app/exports/` accumulates generated PDF/CSV/XLSX reports over time — monitor disk usage and prune old exports per your retention policy (the `report_exports` table keeps a record of what was generated even if the underlying file is later removed).

## 9. Web Server

Point your Nginx/Apache document root at `public/`, following standard Laravel vhost configuration. No framework-specific configuration is required beyond that.

## 10. Post-Deploy Smoke Test

1. Log in as the seeded (or your real) admin account.
2. Create a visitor and assign them to an officer.
3. Log in as that officer, log an outreach attempt (call → connected → visit scheduled).
4. Confirm the visitor's status flips automatically.
5. Log a follow-up visit and confirm status reaches "Completed".
6. Visit `/admin/reports` and confirm KPI numbers match what you just created.
7. Export a PDF/CSV/XLSX report and confirm the download works and appears under Export History.
8. Run `php artisan visitation:send-daily-reminders` manually and check `storage/logs/laravel.log` (or your real inbox once SMTP is configured) for the email.
9. Confirm `php artisan queue:failed` is empty.

## 11. Backups

- `mysqldump fota_visitation` on a regular cadence (daily recommended given outreach data changes frequently).
- Include `storage/app/exports/` in backups if generated reports must be retained beyond what's re-derivable from the database.

## 12. Future Extension Points

- **Twilio SMS sending** (currently logged only, not sent): hook into `app/Http/Controllers/Officer/OutreachLogController.php` and `app/Http/Controllers/Admin/OutreachLogController.php` where `sms_content` is saved — the `outreach_logs.sms_provider_message_id` column already exists, unused, ready to store the Twilio message SID once wired up.
- **PWA / offline support for officers in the field**: add a service worker and `public/manifest.json`, registered from `resources/views/layouts/app.blade.php`.
