# Laravel Nimbus Research

Tujuan utama project ini adalah untuk eksplorasi API Laravel berbasis OpenAPI (Laravel Nimbus).

## Quick Start

1. Install dependency backend:
```bash
composer install
```

2. Setup environment:
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

3. Setup database modul:
```bash
php artisan app:setup-database
```

4. Set relay API untuk Nimbus di `.env`:
```env
NIMBUS_API_BASE_URL=http://127.0.0.1:8000
```

5. Jalankan aplikasi dengan 2 port berbeda:
```bash
# terminal 1: API
php artisan serve --port=8000

# terminal 2: Nimbus UI
php artisan serve --port=8001
```

## Akses

- Nimbus UI: `http://127.0.0.1:8001/nimbus`
- API runtime: `http://127.0.0.1:8000/api/v1`

## Catatan Penting

- Konfigurasi Nimbus: `config/nimbus.php`
- Sumber OpenAPI:
  - `docs/openapi-v1.yaml`
  - `docs/openapi-v2.yaml`
- Endpoint backend yang aktif saat ini berada di prefix `api/v1`.
