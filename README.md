# FOTA Visitation & Follow-up Management System

A Laravel application for Foundation of Truth Assembly (FOTA) to track first-time visitors from initial capture through outreach (calls, texts, visits) to a resolved status, with reporting and automated reminders for church leadership.

## Features

- **Two roles**: Admin/Office Staff (full access) and Assigned Officer (own visitors only).
- **Visitor lifecycle tracking**: New/Assigned → Contacted → Visit Scheduled → Visited → Completed, plus Pending Follow-up and Not Interested/Closed, computed automatically from outreach history (`App\Services\VisitorStatusEngine`), with manual override support.
- **Outreach logging**: branching call/text/visit form capturing connection outcome, FOTA (discipleship) interest, scheduled visits, and follow-up notes.
- **Reporting dashboard**: KPI cards, officer performance breakdown, and Chart.js trends, filterable by date range and officer.
- **Exports**: PDF, CSV, and Excel, with a retained export history.
- **Automation**: daily officer reminders, 3-day overdue escalation to admins, and weekly/monthly/yearly summary emails — all via the Laravel scheduler and queued mail.
- **Audit trail** for status changes and reassignments, bulk officer assignment, and global visitor search/filter.

## Tech Stack

Laravel 12, MySQL, Blade + Tailwind v4 (Vite), Alpine.js (CDN, UI-only), Chart.js (CDN), `barryvdh/laravel-dompdf`, `maatwebsite/excel`, database-backed queues, PHPUnit.

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# configure DB_* in .env, then:
php artisan migrate:fresh --seed
npm run build
composer dev   # runs server + queue listener + logs + vite concurrently
```

Seeded demo login: `admin@fota.church` / `password` (also 5 officer accounts: `officer1@fota.church` … `officer5@fota.church` / `password`).

## Testing

```bash
php artisan test
```

Covers the status engine's transition rules (including the "Completed requires both Contacted AND Visited" rule), role-based access control, reporting aggregate correctness, scheduled command behavior, and the audit trail.

## Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for environment setup, queue worker configuration, cron scheduling, and mail provider swap-in instructions.
