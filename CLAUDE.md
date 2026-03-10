# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Laravel 12 + Filament v3 admin panel for managing Hearthstone Battlegrounds card and composition data. Provides a REST API (Sanctum auth) consumed by an Electron overlay app (`hs-bg-tracker`). Runs in Docker (PHP 8.3 + MySQL 8.0).

## Common Commands

### Docker Development

```bash
docker-compose up --build          # Start app (port 8000) + MySQL (port 3306)
docker-compose exec app bash       # Shell into container
```

The `docker-compose.yml` startup command handles: composer install, config/route/view/filament caching, migrations, and artisan serve.

### Testing & Linting

```bash
# In container:
./vendor/bin/pest                  # Run all tests (Pest PHP)
./vendor/bin/pest tests/Feature/SomeTest.php  # Single test file
./vendor/bin/pint                  # PHP code style (Laravel Pint)

# On host (if npm installed):
npm run lint                       # ESLint
npm run format                     # Prettier
npm run types:check                # Vue TypeScript check
```

### Custom Artisan Commands

```bash
php artisan cards:import                    # Fetch BG cards from HearthstoneJSON API
php artisan data:seed-from-json {path}      # Import cards + comps from bg-data.json
php artisan db:seed --class=AdminUserSeeder # Create admin user
```

## Architecture

### Domain Models

- **Card** — BG card data (keyed by `dbf_id` unique). JSON-cast fields: `races`, `mechanics`, `referenced_tags`.
- **Comp** — Composition/archetype. Two card relationships through pivot: `coreCards()` (role=core) and `addonCards()` (role=addon), both ordered by `sort_order`.
- **CompCard** — Pivot model (`comp_id`, `card_dbf_id`, `role` enum, `sort_order`). No timestamps.

### Filament Admin (`/admin`)

Panel configured in `AdminPanelProvider`. Resources auto-discovered from `app/Filament/Resources/`.

- **CardResource** — CRUD with filters (tech_level, race, set_name)
- **CompResource** — CRUD with card picker (searchable multi-select using Card options). `CreateComp` and `EditComp` pages have `afterCreate`/`afterSave` hooks that sync CompCard pivot records.

### REST API (`routes/api.php`)

All routes under `auth:sanctum` middleware. Controller: `Api\DataController`.

| Endpoint | Returns |
|----------|---------|
| `GET /api/data` | Full dataset in ScrapedData format (camelCase keys, cards keyed by string dbfId) |
| `GET /api/comps` | Comp list (filters: tier, hidden) |
| `GET /api/comps/{comp}` | Single comp |
| `GET /api/cards` | Card list (filters: tech_level, race) |
| `GET /api/cards/{dbfId}` | Single card |

API responses use `CardResource` and `CompResource` which transform snake_case DB fields to camelCase for compatibility with the Electron app's `ScrapedData` type.

### Authentication

- **Web**: Session-based (Fortify) with 2FA support
- **API**: Laravel Sanctum token authentication

### Frontend

Vue 3 + Inertia.js + Tailwind CSS 4. Used for settings/profile pages and dashboard. The Filament admin panel uses Blade/Livewire (no frontend build needed).

## CI/CD

GitHub Actions run on push/PR to main/develop/master:
- **lint.yml**: Pint + Prettier + ESLint
- **tests.yml**: Pest on PHP 8.4 and 8.5 with SQLite in-memory

## Docker Notes

- Named volume `vendor_data` maps to `/var/www/html/vendor` to avoid slow Windows bind mount performance
- Config/route/view/filament caching runs at container startup for performance
- MySQL healthcheck ensures app waits for DB readiness
