# AGENTS.md — ArenaHub

## Stack

- **Laravel 13** (`laravel/framework ^13.8`) + **PHP ^8.3**
- **Laravel Breeze** (Blade stack) for auth scaffolding
- **Tailwind CSS v3** + **Vite 8** via `laravel-vite-plugin`; **Alpine.js** for landing page interactivity
- **SQLite** default; DB-driven sessions, cache, and queues (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`)
- **Simple QRCode** v4.2, **DomPDF** v3.1, **Fast Excel** v5.7, **Chart.js** (CDN in admin dashboard)
- **Midtrans** (`midtrans/midtrans-php`, Snap sandbox) primary payment gateway

## Setup

```bash
composer setup && php artisan db:seed && php artisan storage:link
```

`.env.example` lacks `MIDTRANS_*` keys — add them manually after setup (see `.env` for reference).

## Dev server

```bash
composer dev
```

Runs concurrently: `php artisan serve`, `queue:listen`, `pail` (log tail), `npm run dev` (Vite HMR).

## Testing

```bash
composer test          # config:clear + php artisan test
./vendor/bin/phpunit
```

Tests use **in-memory SQLite** (phpunit.xml). Use `DatabaseMigrations` or `RefreshDatabase` trait when tests query custom tables.

phpunit.xml overrides `QUEUE_CONNECTION=sync`, `CACHE_STORE=array`, `SESSION_DRIVER=array` — important since defaults are `database`.

## Linting

```bash
./vendor/bin/pint
```

## Demo accounts (seeded)

| Role | Email | Password |
|---|---|---|
| Admin | admin@arenahub.com | password |
| User | user@arenahub.com | password |

## Architecture

### Key paths

| Path | Purpose |
|---|---|
| `routes/web.php` | All routes — landing, user, admin prefixes |
| `app/Http/Middleware/CheckRole.php` | Role middleware (alias `role` in `bootstrap/app.php`, used as `role:user` / `role:admin`) |
| `app/Http/Controllers/User/PaymentController.php` | Midtrans Snap token generation, finish callback, webhook notification |
| `app/Services/MidtransService.php` | Snap token creation, transaction status, status mapping |
| `app/Services/WhatsAppService.php` | **Log-only** — no real API integration yet |

### Database tables & status enums

| Table | Status fields |
|---|---|
| `bookings` | `status` = `pending` \| `approved` \| `completed` \| `cancelled`; `payment_status` = `unpaid` \| `waiting_confirmation` \| `paid` \| `failed` |
| `payments` | `status` = `pending` \| `valid` \| `invalid`; `gateway` = `midtrans` or null; `gateway_data` = JSON |

### Routes

| Path | Auth | Role |
|---|---|---|
| `/` | Guest | — |
| `/dashboard` | Auth | Redirects by role |
| `/user/*` | Auth | `user` |
| `/admin/*` | Auth | `admin` |
| `POST /payments/midtrans-notification` | No CSRF | Midtrans webhook (`withoutMiddleware([VerifyCsrfToken::class])`) |

### Payment flow (Midtrans)

1. User creates booking → redirected to `PaymentController::pay()`
2. Controller generates **Snap token** via `MidtransService::createSnapToken()` → Midtrans keys from `config('services.midtrans.*')` / `.env`
3. View loads `snap.js` from sandbox, calls `snap.pay(snapToken)`
4. On success/pending → posts to `midtransFinish()` which sets `payment.status=valid`, `booking.status=approved`, `booking.payment_status=paid`, generates QR code, sends WhatsApp log
5. **Webhook fallback**: `POST /payments/midtrans-notification` (no CSRF) — handles async notification from Midtrans

### Manual payment (admin approval — alternative path)

6. Admin approves in admin panel → same QR + WhatsApp flow
7. Admin rejects → `payment.status=invalid`, `booking.payment_status=failed`, `admin_notes` recorded

### Booking conflict validation

Done in `User/BookingController::store()`. Checks overlapping start/end times on same field+date where `status != cancelled`. Also validates operating hours and date >= today.

### Auto schedule recommendation

`User/BookingController::getAvailableSlots()` returns hourly slots with `recommendation_score` (0–100%) and label ("Sangat Direkomendasikan" ≥80%, "Direkomendasikan" ≥50%, "Tersedia" >0%, "Jam Ramai" =0%). Consumed via JS fetch on booking create page.

### Check-in rules

- Booking must be `approved`, `payment_status=paid`, date = today, not yet checked in
- Admin enters booking code → `checked_in_at` set, status → `completed`

### Notable conventions

- `role` middleware alias in `bootstrap/app.php`
- Standalone landing page (no Blade layout inheritance)
- Factory default: user role
- Migrations: `0001_01_01_*` for default Laravel tables, `2025_01_01_*` for app tables, then timestamped additions
- `@push('scripts')` / `@stack('scripts')` for page-specific JS (booking slots, Midtrans Snap, Chart.js, facilities CRUD)
- `npm install` respects `.npmrc` (`ignore-scripts=true`)
- Midtrans notification webhook **must be reachable from internet** (currently ngrok with custom domain — update `APP_URL` in `.env` to match the ngrok custom URL)
