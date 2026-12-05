# Gym Management System

A premium, database-driven gym management application built with Laravel 12, Bootstrap 5.3, Chart.js, and MySQL.

## Tech Stack

- Laravel 12 / PHP 8.2+
- MySQL / MariaDB
- Blade templates
- Bootstrap 5.3, Bootstrap Icons
- Chart.js
- Vite

## Requirements

- PHP 8.2 or newer with `pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, `fileinfo`
- Composer 2
- Node.js 20+ and npm
- MySQL 8 or MariaDB 10.4+

## Installation

1. Clone the repository and enter the project directory.

2. Install PHP dependencies:

```bash
composer install
```

3. Create the environment file and application key:

```bash
copy .env.example .env
php artisan key:generate
```

4. Create a MySQL database named `gym_management`, then update the `DB_*` values in `.env` if your credentials differ.

5. Run the database migrations:

```bash
php artisan migrate
```

6. Install frontend dependencies and build assets:

```bash
npm install
npm run build
```

7. Seed roles, permissions and the default administrator:

```bash
php artisan db:seed
```

8. Link storage for uploaded files:

```bash
php artisan storage:link
```

9. Start the development server:

```bash
php artisan serve
```

The application is available at `http://localhost:8000`.

Default administrator account (change the password after first login):

- Email: `admin@gym.test`
- Password: `Admin@12345`

## Development

```bash
npm run dev
php artisan serve
```

Run the test suite:

```bash
php artisan test
```

## Project Structure

- `app/Http/Controllers` - application controllers
- `app/Http/Requests` - form request validation
- `app/Models` - Eloquent models
- `app/Policies` - authorization policies
- `app/Services` - business logic
- `database/migrations` - schema
- `database/seeders` - seed data
- `resources/views` - Blade templates
- `resources/css` - application styles
- `resources/js` - application scripts

## Modules

The system is being built in phases. Current status:

- Phase 1: Project setup - complete
- Phase 2: Database, migrations, models - complete
- Phase 3: Authentication and roles - complete
- Phase 4: Admin layout and dashboard - complete
- Phase 5: Members and memberships - complete
- Phase 6: Trainers and training packages - complete
- Phase 7: Classes and bookings
- Phase 8: Attendance
- Phase 9: Payments and expenses
- Phase 10: Equipment and lockers
- Phase 11: Diet plans and body measurements
- Phase 12: Staff management
- Phase 13: Reports and settings
- Phase 14: AJAX and UI polish
- Phase 15: Testing and documentation

## Security

- `.env` is excluded from version control.
- Never commit credentials or application secrets.
