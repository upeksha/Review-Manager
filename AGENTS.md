# AGENTS

This repository powers ReviewPilot QR, a self-serve Laravel SaaS for local businesses collecting Google reviews through QR funnels.

## Default working expectations

- Prefer configuration-driven decisions over hard-coded limits or entitlements.
- Keep Phase 1 copy simple, professional, and suitable for small business owners.
- Preserve tenant safety. Every business-facing query or route should respect ownership boundaries.
- Use Laravel conventions first: Form Requests, middleware, Blade components, factories, and feature tests.
- When billing work is blocked by Stripe setup, install structural pieces cleanly and stop short of brittle placeholder logic.

## Current product shape

- Plans: `free`, `growth`
- Primary tenant record: `Business`
- Current billing foundation: Laravel Cashier on the `User` model
- Phase 1 dashboard sections: overview, QR codes, customers, campaigns, feedback, settings, billing

## Practical guardrails

- Validate Google review URLs with a practical Google-specific URL rule.
- Prefer single-owner business flows unless the repo later introduces teams.
- Seed demo data only for local development, and label it clearly.
- Required tests must cover registration, verification presence, onboarding, authorization, and plan resolution.
