# Feature Test Guardian

Use this skill when adding or reviewing Laravel feature tests.

## Focus

- Test real user outcomes, not framework internals.
- Prefer `RefreshDatabase`.
- Cover authorization failures as well as happy paths.

## In this repo

- Critical Phase 1 flows are registration, email verification presence, onboarding, business ownership boundaries, and plan resolution.
- Route redirects matter because onboarding and verification change the normal Breeze defaults.

## Done looks like

- Tests describe behavior in plain language.
- Factories create realistic tenant data.
- Failures point clearly to the broken user flow.
