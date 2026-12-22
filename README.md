<!-- # FILE: README.md -->
# CyberDesk
Sales, expenses, reconciliation and daily PDF reports for a single-operator cyber cafe (Laravel, KES).
M-Pesa API integration is intentionally out of scope: M-Pesa is tracked as an account only.

## Local setup (from a clone)
    composer install
    copy .env.example .env
    php artisan key:generate
    New-Item database/database.sqlite
    php artisan migrate --seed
    php artisan serve

In `.env` use `DB_CONNECTION=sqlite` (the default path is database/database.sqlite).

Login: `admin@cyberdesk.local` / `changeme123`. Change it:

    php artisan tinker
    App\Models\User::first()->update(['password' => bcrypt('NEW-PASSWORD')]);

## Scheduler
Local: run `php artisan schedule:work` in a second terminal, or `php artisan reports:generate-daily --date=2026-12-22`.

cPanel cron (replace USERNAME and the path; check the PHP path with your host):

    * * * * * /usr/bin/php /home/USERNAME/cyberdesk/artisan schedule:run >> /dev/null 2>&1

## cPanel
Set MySQL details, `APP_ENV=production` and `APP_DEBUG=false` in `.env`, point the domain's document root to `cyberdesk/public`, then run `composer install --no-dev` and `php artisan migrate --seed --force`.

## Data
Add or edit services on the Services page. Count money after the last sale; if more sales follow, enter the count again.
`php artisan migrate:fresh --seed` wipes ALL data, including past records. Use it for test data only.
