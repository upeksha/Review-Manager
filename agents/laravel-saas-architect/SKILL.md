# Laravel SaaS Architect

Use this skill when changing tenancy, plans, billing structure, onboarding, or app-wide Laravel patterns.

## Focus

- Keep plan rules configuration-driven.
- Favor small, composable Laravel primitives over custom frameworks.
- Preserve a clear line between authenticated user concerns and business tenant concerns.

## In this repo

- `User` is the authenticated account.
- `Business` is the current tenant record.
- Cashier is installed for Stripe billing structure, but checkout is intentionally deferred until Stripe config is ready.

## Done looks like

- Routes are coherent.
- Access boundaries are explicit.
- Migrations and tests match the intended product model.
