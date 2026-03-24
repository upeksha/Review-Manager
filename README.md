# ReviewPilot QR

ReviewPilot QR is a Laravel SaaS for local businesses that collect Google reviews through QR codes, review request emails, and win-back campaigns.

## What’s included

- self-serve signup, login, password reset, and email verification
- onboarding with business creation
- business settings for Google review URL, timezone, brand color, and logo
- centralized Free / Growth plan system
- QR code management and branded public review funnel
- private negative feedback capture
- customer CRUD, search, filters, and CSV import
- review request campaigns and win-back campaigns
- campaign tracking, unsubscribe support, and dashboard stats
- Stripe Cashier billing foundation
- queued campaign delivery and basic activity logging

## Local setup

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan test
php artisan serve
```

For a clean local reset:

```bash
php artisan migrate:fresh --seed
php artisan test
```

## Demo seed data

Local seeding creates a clearly labeled demo account only in the `local` environment:

- email: `demo@reviewpilotqr.local`
- password: `password`

The demo business includes:

- one QR code
- sample customers
- a draft review request campaign

## Queue setup

Campaign emails are sent through queued jobs.

Recommended local worker:

```bash
php artisan queue:work --queue=campaigns,default --tries=3
```

Recommended production worker:

```bash
php artisan queue:work --queue=campaigns,default --sleep=3 --tries=3 --max-time=3600
```

Queue failures can be reviewed with:

```bash
php artisan queue:failed
php artisan queue:retry all
```

## Scheduler setup

The scheduler currently prunes old queue metadata:

- `queue:prune-batches --hours=48`
- `queue:prune-failed --hours=168`

Production cron entry:

```bash
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

## Email provider setup

Set standard Laravel mailer variables in `.env`, for example:

```env
MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="ReviewPilot QR"
```

Campaign emails include:

- business branding where available
- tracked campaign links
- unsubscribe links that set `customers.opted_out_at`

## Stripe setup

Billing uses Laravel Cashier.

Required environment variables:

```env
CASHIER_KEY=pk_test_or_live_...
CASHIER_SECRET=sk_test_or_live_...
CASHIER_WEBHOOK_SECRET=whsec_...
STRIPE_PRICE_GROWTH=price_...
BILLING_ENFORCE_PAID_FEATURES=true
```

Notes:

- the billing portal requires Stripe to be configured and a Stripe customer to exist
- Cashier expects the webhook endpoint at `/stripe/webhook`
- paid campaign features are blocked when `BILLING_ENFORCE_PAID_FEATURES=true` and the subscription is not active or on grace period

## Public route hardening

Public routes are rate-limited:

- QR funnel routes
- email review smart links
- win-back click routes
- unsubscribe routes

Invalid or expired public tokens return safe branded error pages without leaking internal data.

## Billing behavior

The app currently supports a practical MVP billing flow:

- upgrade to Growth via Stripe Checkout
- open Stripe Billing Portal
- cancel Growth at period end
- resume during grace period

Because the app only has one paid plan today, “downgrade to Free” is represented by cancelling Growth.

## Activity logging

Lightweight activity logs are recorded for events such as:

- business created
- QR code created
- customer import completed
- campaign send queued
- unsubscribe completed
- billing actions started or changed

## Deployment checklist

- configure app URL, mail, queue, cache, and database
- run `php artisan migrate --force`
- run `php artisan config:cache`
- run `php artisan route:cache`
- run `php artisan view:cache`
- start at least one queue worker for `campaigns,default`
- configure cron for `schedule:run`
- configure Stripe webhook to `/stripe/webhook`
- configure `BILLING_ENFORCE_PAID_FEATURES=true` in production
- verify public storage is linked with `php artisan storage:link`

## Launch checklist

- create a real Growth Stripe price and set `STRIPE_PRICE_GROWTH`
- verify billing checkout, portal, cancel, and resume flows
- send a review request campaign to test recipients
- send a win-back campaign to test recipients
- verify unsubscribe links work end to end
- verify queue workers are processing jobs
- verify public route throttling in staging
- verify negative feedback emails reach the business owner
- verify billing webhooks are hitting production successfully

## Testing

```bash
php artisan test
```
