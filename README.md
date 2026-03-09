# Laravel Nimbus Research

The main goal of this project is to try Nimbus for OpenAPI-based Laravel API exploration.

## Research Notes
[Laravel Nimbus API Docs (Notion)](https://discovered-order-684.notion.site/Laravel-Nimbus-API-Docs-31dbdbfd7900808fbee4ea3774c58a5b?pvs=74)

## Quick Start

1. Install backend dependencies:
```bash
composer install
```

2. Set up environment:
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

3. Set up module database:
```bash
php artisan app:setup-database
```

4. Set Nimbus API relay in `.env`:
```env
NIMBUS_API_BASE_URL=http://127.0.0.1:8000
```

5. Run the app on 2 different ports:
```bash
# terminal 1: API
php artisan serve --port=8000

# terminal 2: Nimbus UI
php artisan serve --port=8001
```

## Access

- Nimbus UI: `http://127.0.0.1:8001/nimbus`
- API runtime: `http://127.0.0.1:8000/api/v1`

## Important Notes

- Nimbus config: `config/nimbus.php`
- OpenAPI sources:
  - `docs/openapi-v1.yaml`
  - `docs/openapi-v2.yaml`
- Active backend endpoints currently use the `api/v1` prefix.
