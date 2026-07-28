# Database schema overview

This project uses a schema dump baseline plus additive, per-table Laravel migrations.

- Baseline: `database/schema/mysql-schema.sql` (created via `artisan schema:dump --prune`).
- Additive migrations: individual files under `database/migrations/**` with clear, per-table responsibility.

## Migration order (high level)

1) Identity and auth
- 2025_10_11_000001_add_phone_country_and_unique_index_to_users.php
- 2025_10_11_000029_create_user_security_table.php

2) Cities and places
- 2025_10_11_000019_create_cities_table.php
- 2025_10_11_000024_create_places_table.php

3) Bookings core and structure
- 2025_10_11_000006_add_currency_to_bookings.php
- 2025_10_11_000010_refine_bookings_structure.php
- 2025_10_11_000040_add_indexes_to_bookings_table.php

4) Booking satellite tables
- 2025_10_11_000020_create_booking_locations_table.php
- 2025_10_11_000021_create_booking_events_table.php
- 2025_10_11_000022_create_booking_assignments_table.php
- 2025_10_11_000023_create_booking_ratings_table.php

5) Driver wallet (used by driver earnings)
- 2025_10_11_000009_create_driver_wallets_table.php
- 2025_10_11_000010_create_driver_wallet_transactions_table.php

6) Drivers and documents
- 2025_10_11_000017_extend_driver_documents_table.php (indexes only)

7) (trimmed)
  Unused device/login telemetry migrations removed to keep schema minimal.

8) (trimmed)
  Unused roles/ACL migrations removed.

9) (trimmed)
  Unused coupons/refunds/commissions/payment methods/payments removed.

10) (trimmed)
  Unused ops/observability/search/metrics migrations removed.

11) OTP enrichment
- 2025_10_11_000013_extend_otps_table_with_purpose_and_timestamps.php

Note: Many legacy tables also exist in the baseline schema (users, bookings, driver_profiles, driver_references, etc.). The above migrations are additive and idempotent.

## Table quick-reference

- users: core identity; `phone_country+phone` unique constraint for multi-country support.
- driver_wallets: per-driver balance, currency (used when completing trips).
- driver_wallet_transactions: ledger entries for credits (ride earnings).
- driver_documents: used for admin verification; indexes added for status/type.
- cities: normalized city records; default timezone and active flag.
- places: saved places and POIs per city.
- bookings: core trip record with `public_code`, `city_id`, `source`, `assigned_at/cancelled_at/completed_at`, and `currency` (default BDT).
- booking_locations: normalized pickup/dropoff waypoints with lat/lng/geohash.
- booking_events: immutable event log for lifecycle/analytics.
- booking_assignments: offers/accept/decline timeline by driver.
- booking_ratings: normalized ratings/feedback.
- payment_methods: vaulted tokens and metadata (provider, last4, brand).
- payments: charges with provider status and timestamps.
- refunds: refunds against payments.
- commissions: policy table for fee/percent by service/vehicle/city.
- driver_wallets: per-driver balance, currency.
- driver_wallet_transactions: ledger entries for credits/debits.
- driver_vehicles: registered vehicles and approvals.
- driver_documents: extended with scope, vehicle link, issue/expiry, verification.
- customer_profiles: per-user default city, preferences.
- user_devices: device/app details and push tokens.
- login_activity: auth telemetry (otp/password/token) and outcomes.
Trimmed (not present now): roles/user_roles, coupons/refunds/commissions, payment methods/payments, devices/login activity, admin ops/notifications/files/audits/feature flags/search/metrics, places/customer_profiles, booking_assignments.

## Conventions

- Default currency: BDT across bookings/payments/wallet.
- Indexes: hot-path indexes for common queries (bookings by status/date, driver, user; OTPs by purpose/destination; etc.).
- All new migrations check `hasTable/hasColumn` and avoid duplicate indexes by name.

## Running migrations

Using Laravel Sail:

- Apply migrations
  - `./vendor/bin/sail artisan migrate`
- Fresh rebuild (destructive)
  - `./vendor/bin/sail artisan migrate:fresh`

Troubleshooting:
- Ensure containers are up: `./vendor/bin/sail up -d`
- Clear caches if needed: `./vendor/bin/sail artisan optimize:clear`
