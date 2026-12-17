# Courtly — Full-Stack PHP & MySQL Application

Sports courts & fields reservation system with a plain HTML/CSS/JS frontend (`public/`) and a framework-free PHP 8+ / MySQL 8+ REST API (`app/`).

## Setup

1. Install dependencies (PHPUnit & phpdotenv):
   ```bash
   composer install
   ```
2. Configure environment variables:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your local MySQL credentials (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`).
3. Create the database, run `schema.sql` and `seed.sql`:
   ```bash
   php scripts/init_db.php
   ```
   Or import `database/schema.sql` and `database/seed.sql` manually in MySQL / phpMyAdmin.
4. Start the local server:
   ```bash
   php -S 127.0.0.1:8000 -t public public/router.php
   ```
   Open `http://127.0.0.1:8000` in your browser.
   For Apache, point your document root to `public/` (rewrite rules are provided in `public/.htaccess`).

## Demo Accounts

All seeded demo users share the password **`Pass1234`**:
- Owner: `owner@courtly.test`
- Customer: `omar@courtly.test`
- Customer: `mariam@courtly.test`

## Running Tests

1. Create a separate `courtly_test` database and ensure `.env.test` matches your MySQL credentials.
2. Run PHPUnit:
   ```bash
   ./vendor/bin/phpunit
   ```
