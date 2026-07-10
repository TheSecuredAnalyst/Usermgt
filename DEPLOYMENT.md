# Deployment Guide — FOTA Visitation System

## Table of Contents

1. [Prerequisites](#1-prerequisites)
2. [Cloning & Installing](#2-cloning--installing)
3. [Environment Configuration](#3-environment-configuration)
4. [Database Setup](#4-database-setup)
5. [Building Frontend Assets](#5-building-frontend-assets)
6. [Queue Worker (Supervisor)](#6-queue-worker-supervisor)
7. [Scheduler (Cron)](#7-scheduler-cron)
8. [Storage & Permissions](#8-storage--permissions)
9. [Web Server](#9-web-server)
10. [Post-Deploy Smoke Test](#10-post-deploy-smoke-test)
11. [Backups](#11-backups)
12. [Future Extension Points](#12-future-extension-points)
13. [Security Hardening Checklist](#13-security-hardening-checklist)
14. [Environment Variable Reference](#14-environment-variable-reference)
15. [Troubleshooting](#15-troubleshooting)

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

## 13. Security Hardening Checklist

- [ ] `APP_ENV=production` and `APP_DEBUG=false` — never expose stack traces to end users.
- [ ] `APP_URL` set to the real HTTPS domain; force HTTPS at the web server/load balancer level.
- [ ] `SESSION_SECURE_COOKIE=true` once served over HTTPS.
- [ ] Database user is least-privilege (SELECT/INSERT/UPDATE/DELETE only, no DDL) — see §3.
- [ ] `.env` is not web-readable and not committed (confirm `.gitignore` still excludes it — it does by default).
- [ ] Seeded demo accounts (`admin@fota.church` / `password`, etc.) — either not seeded in production at all, or their passwords changed immediately after first login.
- [ ] `php artisan config:cache`, `route:cache`, and `view:cache` run after every deploy for both performance and to catch config errors before they hit users.
- [ ] Regular `composer audit` / `npm audit` in CI or before each deploy to catch known-vulnerable dependencies.
- [ ] Backups (§11) are tested with an actual restore at least once, not just taken on faith.

## 14. Environment Variable Reference

| Variable | Required | Notes |
|---|---|---|
| `APP_NAME` | Yes | Shown in email subjects, page titles |
| `APP_ENV` | Yes | `production` in production |
| `APP_KEY` | Yes | Generated via `php artisan key:generate` — never share/commit this |
| `APP_DEBUG` | Yes | Must be `false` in production |
| `APP_URL` | Yes | Full HTTPS URL, used in generated links (e.g. mail button URLs) |
| `DB_CONNECTION` | Yes | `mysql` |
| `DB_HOST` / `DB_PORT` | Yes | — |
| `DB_DATABASE` | Yes | Dedicated database, not shared with other apps |
| `DB_USERNAME` / `DB_PASSWORD` | Yes | Least-privilege user — see §3 |
| `QUEUE_CONNECTION` | Yes | `database` — no Redis needed |
| `MAIL_MAILER` | Yes | `log` locally; `smtp`/`mailgun`/`ses` in production |
| `MAIL_HOST` / `MAIL_PORT` / `MAIL_USERNAME` / `MAIL_PASSWORD` / `MAIL_ENCRYPTION` | If `MAIL_MAILER=smtp` | — |
| `MAILGUN_DOMAIN` / `MAILGUN_SECRET` | If `MAIL_MAILER=mailgun` | — |
| `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | Yes | Sender identity on all outgoing mail |
| `FOTA_OFFICE_EMAILS` | Yes | Comma-separated; recipients for escalation + weekly/monthly/yearly summaries |
| `SESSION_DRIVER` | Yes | `database` (default) |
| `SESSION_SECURE_COOKIE` | Recommended | `true` once on HTTPS |
| `FILESYSTEM_DISK` | Yes | `local` — exports are written under `storage/app/exports/` |

## 15. Troubleshooting

**"Vite manifest not found" on any page.** `npm run build` hasn't been run (or `public/build/` was deleted/not deployed). Run `npm run build` and confirm `public/build/manifest.json` exists.

**Emails never arrive but no errors either.** Check `MAIL_MAILER` — if it's still `log`, mail is being written to `storage/logs/laravel.log`, not sent. This is the default until real SMTP/Mailgun credentials are configured (§3).

**Scheduled jobs never run.** Confirm the crontab entry from §7 is actually installed for the correct user (`crontab -l -u www-data`), and that `php artisan schedule:list` shows all 5 jobs with sane "next due" times. `schedule:run` only *dispatches* jobs whose time has come — it must run every minute to have a chance of catching each one.

**Queued mail sits in the `jobs` table and never sends.** The queue worker isn't running. Check `supervisorctl status` (§6) and `storage/logs/worker.log`. A one-off manual drain: `php artisan queue:work --once`.

**PDF export fails or produces a blank page.** Usually a missing PHP extension (`gd` or `imagick`) or a Blade error inside `resources/views/exports/report.blade.php` — check `storage/logs/laravel.log` for the underlying exception; dompdf itself doesn't need a system binary (unlike wkhtmltopdf-based solutions).

**Bulk visitor upload silently skips rows.** By design — rows with a phone number that already exists in `visitors` are skipped, not overwritten, and listed in the "Skipped" section of the import results. Rows failing validation (missing `first_name`/`last_name`/`phone`/`first_visit_date`) appear under "Failed validation" with the row number and reason.

**`sqlite3` extension missing when running `php artisan test` locally.** The test suite uses an in-memory sqlite database (`phpunit.xml`) regardless of the app's production MySQL connection. Install the `sqlite3` PHP extension for your PHP version (e.g. `sudo apt install php8.3-sqlite3` on Debian/Ubuntu) and restart PHP-FPM/CLI.
