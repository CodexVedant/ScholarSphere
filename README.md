# SMS — Student Management System

A Laravel-based Student Management System (SMS) for managing students, courses, and related records.

## Technologies
- PHP (>= 8.0)
- Laravel (latest compatible)
- MySQL / MariaDB (or any supported DB)
- Composer
- Node.js + npm

## Quick setup (local device)
1. Open PowerShell or CMD and change directory to where you want the project:
   - PowerShell / CMD: cd "C:\path\to\projects"

2. Create the project locally (choose one option below), or skip to "If you already have the sms folder" if the folder exists.

Option A — Using Composer (recommended):
- composer create-project laravel/laravel sms --prefer-dist
- cd sms

Option B — Using Laravel Installer:
- composer global require laravel/installer
- laravel new sms
- cd sms

3. Copy environment file and generate app key:
- PowerShell: Copy-Item .env.example .env
- CMD: copy .env.example .env
- php artisan key:generate

4. Configure database and other settings in .env:
- Set DB_DATABASE, DB_USERNAME, DB_PASSWORD and other keys.

5. Install PHP dependencies (if not already present) and run migrations:
- composer install
- php artisan migrate
- php artisan db:seed   (optional)

6. Install frontend dependencies and build assets:
- npm install
- npm run dev   (or npm run build)

7. Serve the application locally:
- php artisan serve
- Visit http://127.0.0.1:8000

### If you already have the sms folder on this device
If the project folder already exists (for example c:\Users\vedan\OneDrive\Desktop\study\SEM-6 PROJECT\SMS), run these commands from that folder:

- Change directory:
  - cd "c:\Users\vedan\OneDrive\Desktop\study\SEM-6 PROJECT\SMS"
- Install PHP dependencies:
  - composer install
- Copy environment and generate key:
  - PowerShell: Copy-Item .env.example .env
  - CMD: copy .env.example .env
  - php artisan key:generate
- Configure .env database credentials
- Run migrations and seeders:
  - php artisan migrate
  - php artisan db:seed   (optional)
- Install frontend deps and build:
  - npm install
  - npm run dev
- Serve locally:
  - php artisan serve
  - Open http://127.0.0.1:8000

## Useful artisan commands
- php artisan migrate:refresh --seed   (refresh DB and reseed)
- php artisan route:list
- php artisan config:cache
- php artisan migrate --step

## Contribution
- Create feature branches and add tests where appropriate.

## License
MIT
