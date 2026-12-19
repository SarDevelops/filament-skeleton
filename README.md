# Filament-skeleton

Admin-panel skeleton: **Laravel 13 · Filament 5 · Livewire 4 · PHP 8.3+**.

## Setup

```bash
composer install            # also runs `php artisan filament:upgrade`, which publishes Filament's assets
cp .env.example .env && php artisan key:generate
php artisan migrate --seed  # seeds an Admin role, the permission modules and admin@example.com / password
php artisan storage:link    # profile pictures and the site logo are served from /storage
```

Change the seeded admin password after the first login. The panel lives at `/admin`.

## Notes

- Profile pictures: `App\Models\User` implements `HasAvatar`, so no vendor files need patching any more.
- Filament assets (`public/css/filament`, `public/js/filament`) are generated, not committed. If you deploy
  with git-ftp, run `php artisan filament:assets` before deploying and upload the output.
- Tests: `php artisan test` (SQLite in memory).
