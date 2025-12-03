# ScolarSphere — Student Management System

A Laravel-based Student Management System (SMS) for managing students, courses, and related records.

## Technologies
- PHP (>= 8.0)
- Laravel (latest compatible)
- MySQL / MariaDB (or any supported DB)
- Composer
- Node.js + npm
- Git

## Quick setup (clone + run)
1. Clone the repository:
   - git clone <repository-url> sms
   - cd sms

2. Install PHP dependencies:
   - composer install

3. Copy environment file and set application key:
   - Windows PowerShell: Copy-Item .env.example .env
   - Windows CMD: copy .env.example .env
   - Unix/macOS: cp .env.example .env
   - php artisan key:generate

4. Configure database and other settings in .env:
   - Set DB_DATABASE, DB_USERNAME, DB_PASSWORD, and other keys.

5. Run migrations and seeders (if any):
   - php artisan migrate
   - php artisan db:seed   (optional)

6. Install frontend dependencies and build assets:
   - npm install
   - npm run dev   (or npm run build)

7. Serve the application locally:
   - php artisan serve
   - Visit http://127.0.0.1:8000

## Steps used to create this project
Option A — Using Composer (recommended):
- composer create-project laravel/laravel sms --prefer-dist
- cd sms
- git init
- (then follow the "Quick setup" steps above)

Option B — Using Laravel Installer:
- composer global require laravel/installer
- laravel new sms
- cd sms
- git init
- (then follow the "Quick setup" steps above)

## Useful artisan commands
- php artisan migrate:refresh --seed   (refresh DB and reseed)
- php artisan route:list
- php artisan config:cache
- php artisan migrate --step

## Contribution
- Create a feature branch, add tests where appropriate, and open a pull request.

## License
MIT
