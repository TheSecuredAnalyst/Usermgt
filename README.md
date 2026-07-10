<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind-v4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind v4">
  <img src="https://img.shields.io/badge/tests-33%20passing-brightgreen" alt="Tests passing">
  <img src="https://img.shields.io/badge/license-proprietary-lightgrey" alt="License">
</p>

# FOTA Visitation & Follow-up Management System

A Laravel application built for **Foundation of Truth Assembly (FOTA)** to manage church outreach to first-time visitors — from initial capture, through multi-channel follow-up (calls, texts, in-person visits), to a resolved status — with real-time reporting and fully automated reminder/escalation emails so no visitor falls through the cracks.

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [How Status Is Computed](#how-status-is-computed)
- [Roles & Permissions](#roles--permissions)
- [Tech Stack](#tech-stack)
- [Data Model](#data-model)
- [Getting Started](#getting-started)
- [Environment Variables](#environment-variables)
- [Testing](#testing)
- [Project Structure](#project-structure)
- [Scheduled Jobs](#scheduled-jobs)
- [Deployment](#deployment)
- [Roadmap](#roadmap)
- [License](#license)

## Overview

Church office staff capture a first-timer's details and assign them to a team member (officer). The officer logs every outreach attempt — was the call answered, was a text sent instead, was a visit scheduled and completed — and the system automatically derives the visitor's lifecycle status from that history. Admins get a real-time dashboard, filterable reports, and PDF/CSV/Excel exports; the whole church office gets automated weekly, monthly, and yearly summary emails without anyone having to remember to send them.

## Key Features

**Visitor lifecycle**
- Auto-computed status taxonomy: `New/Assigned` → `Contacted` → `Visit Scheduled` → `Visited` → `Completed` (requires **both** a successful contact *and* a successful visit), plus `Pending Follow-up` and `Not Interested/Closed`
- Manual status override with an audit-logged lock/release mechanism, for the rare case the auto-computed status needs correcting
- Branching outreach form: call → connected? → FOTA interest? → visit scheduled?; not connected → text sent?; visit → visited? → conversation summary + spiritual notes

**Admin tools**
- Full visitor CRUD, global search/filter, bulk officer reassignment
- **Bulk CSV/Excel upload** with a downloadable template, duplicate-phone detection, and per-row validation reporting
- Officer/admin account management
- Complete audit trail of every status change and reassignment (who, when, why)

**Reporting**
- Dashboard KPI cards + Chart.js trend charts (new visitors/week, completion rate/week)
- Filterable report page (today / week / month / year / custom range, by officer)
- Officer performance breakdown (assigned vs. completed vs. pending)
- PDF, CSV, and Excel export, with a retained export history

**Automation** (Laravel Scheduler + queued mail)
- Daily reminder email to each officer for visits/follow-ups due today
- Escalation email to admins when a visitor sits in `Pending Follow-up` for more than 3 days
- Weekly (Mon 8am), monthly (1st), and yearly (Jan 1st) summary emails with PDF + Excel attachments

## How Status Is Computed

All status logic lives in one place: [`App\Services\VisitorStatusEngine`](app/Services/VisitorStatusEngine.php). Every time an outreach attempt is logged, an Eloquent observer ([`OutreachLogObserver`](app/Observers/OutreachLogObserver.php)) triggers a full recompute from the visitor's *entire* outreach history — not an incremental patch — which avoids drift bugs. The single most important rule, guarded by a dedicated test suite:

> **`Completed` requires a genuinely successful call (`connected = true`) AND a genuinely successful visit (`visited = true`)** — an attempted-but-unanswered call or an attempted-but-missed visit does not count.

A manual override sets `status_locked_by_officer = true`, which short-circuits auto-recompute until an admin explicitly releases it.

## Roles & Permissions

| | Admin / Office Staff | Assigned Officer |
|---|---|---|
| View/manage all visitors | ✅ | ❌ (own assigned visitors only, policy-enforced) |
| Create/edit/delete visitors | ✅ | ❌ |
| Bulk assign / bulk upload | ✅ | ❌ |
| Log outreach attempts | ✅ (any visitor) | ✅ (own visitors only) |
| Override visitor status | ✅ | ✅ (own visitors only) |
| Reports, exports, export history | ✅ | ❌ |
| Manage officer/admin accounts | ✅ | ❌ |

## Tech Stack

- **Backend**: Laravel 12 (PHP 8.3+), MySQL 8
- **Frontend**: Blade + Tailwind v4 (via Vite), Alpine.js (CDN, UI-only interactions), Chart.js (CDN)
- **Exports**: `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (CSV/XLSX, import & export)
- **Queues**: database-backed (`QUEUE_CONNECTION=database`) — no Redis required
- **Testing**: PHPUnit, sqlite in-memory test database

## Data Model

| Table | Purpose |
|---|---|
| `users` | Admins and officers (single table, `role` enum) — officers are login-capable users |
| `visitors` | First-timer records, current status, assignment, soft-deletable |
| `outreach_logs` | One row per call/text/visit attempt, drives the status engine |
| `audit_logs` | Polymorphic field-change history (status overrides, reassignments) |
| `report_exports` | Retained history of generated PDF/CSV/XLSX reports |

## Getting Started

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# configure DB_* in .env (see Environment Variables below), then:
php artisan migrate:fresh --seed
npm run build
composer dev   # runs server + queue listener + logs + vite concurrently
```

Seeded demo logins (all password `password`):

| Account | Email |
|---|---|
| Admin | `admin@fota.church` |
| Officer (×5) | `officer1@fota.church` … `officer5@fota.church` |

The seeder creates 40 visitors deliberately spread across all 7 statuses so every dashboard KPI and status badge has real data to look at immediately.

## Environment Variables

| Variable | Purpose | Default |
|---|---|---|
| `DB_*` | MySQL connection | — (see [DEPLOYMENT.md](DEPLOYMENT.md)) |
| `QUEUE_CONNECTION` | Queue driver | `database` |
| `MAIL_MAILER` | Mail driver | `log` (writes to `storage/logs/laravel.log` — swap for `smtp`/`mailgun` in production) |
| `FOTA_OFFICE_EMAILS` | Comma-separated recipients for escalation + summary emails | — |

Full production `.env` walkthrough (dedicated DB user, real SMTP, etc.) is in [DEPLOYMENT.md](DEPLOYMENT.md).

## Testing

```bash
php artisan test
```

33 tests covering: the status engine's transition rules (unit-tested in isolation, including the successful-vs-attempted distinction above), role-based access control, reporting aggregate correctness against hand-counted fixtures, bulk upload (import, duplicate-skip, partial-failure reporting), scheduled command behavior (`Mail::fake()` assertions), and the audit trail.

```bash
./vendor/bin/pint    # code style
```

## Project Structure

```
app/
├── Console/Commands/    # 5 scheduled jobs (reminders, escalation, summaries)
├── DataTransferObjects/ # ReportFilter (date-range + officer filter)
├── Enums/               # VisitorStatus (the 7-state taxonomy)
├── Exports/ Imports/     # maatwebsite/excel classes
├── Http/Controllers/
│   ├── Admin/            # full visitor/officer/report management
│   └── Officer/          # scoped to own assigned visitors
├── Mail/                 # 5 Mailables (queued, markdown templates)
├── Models/
├── Observers/            # OutreachLogObserver → triggers status recompute
├── Policies/             # VisitorPolicy (officer-ownership enforcement)
└── Services/             # VisitorStatusEngine, ReportService, ExportService, AuditService
```

## Scheduled Jobs

Registered in [`routes/console.php`](routes/console.php):

| Command | Schedule | Purpose |
|---|---|---|
| `visitation:send-daily-reminders` | Daily 06:00 | Visits/follow-ups due today, grouped per officer |
| `visitation:escalate-pending-visitors` | Daily 06:30 | `Pending Follow-up` visitors stale >3 days → admin email |
| `visitation:send-weekly-report` | Mon 08:00 | Prior week's summary + PDF/XLSX attachments |
| `visitation:send-monthly-report` | 1st, 08:00 | Prior month's summary |
| `visitation:send-yearly-report` | Jan 1, 08:00 | Prior year's summary |

Requires a cron entry driving `php artisan schedule:run` every minute in production — see [DEPLOYMENT.md](DEPLOYMENT.md).

## Deployment

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for the full production setup: dedicated database user, real SMTP/Mailgun/SendGrid configuration, Supervisor queue worker config, cron scheduler entry, storage permissions, and a post-deploy smoke test checklist.

## Roadmap

Deferred by design, with extension points already left in the codebase (see DEPLOYMENT.md §12):

- **Twilio SMS sending** — outreach logs already have an unused `sms_provider_message_id` column ready for it
- **PWA / offline support** for officers logging visits in the field

## License

Proprietary. Built for Foundation of Truth Assembly by **Arx Amani Technologies Limited**.
