# Service Booking API (Laravel)

## Requirements
- PHP 8.2+
- Composer
- MySQL 8+

## Setup
1. Copy environment file:
   - `cp .env.example .env`
2. Configure database values in `.env`:
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - On Linux/WSL with MySQL `root` socket auth, keep `DB_HOST=localhost` (not `127.0.0.1`)
3. Install dependencies:
   - `composer install`
4. Generate app key:
   - `php artisan key:generate`
5. Run migrations and seed data:
   - `php artisan migrate --seed`
6. Start API:
   - `php artisan serve`

API base URL: `http://localhost:8000/api`

## Admin Panel (Filament)
- URL: `http://localhost:8000/admin`
- Seeded admin credentials:
  - Email: `admin@booking.local`
  - Password: `admin12345`

Providers/admins can review booking requests and use row actions in the Bookings page to accept or reject pending bookings.

## Main Endpoints
- `GET /api/services`
- `POST /api/services`
- `GET /api/services/{id}`
- `PUT /api/services/{id}`
- `GET /api/booking`
- `POST /api/booking`
- `GET /api/booking/{id}`
- `PUT /api/booking/{id}`

## Status Transition Rules
- Service:
  - `draft -> published`
  - `published -> archived`
  - `archived -> draft`
- Booking:
  - `pending -> accepted`
  - `pending -> rejected`

Invalid transitions return `409 Conflict`.
Validation errors return `422 Unprocessable Entity`.
