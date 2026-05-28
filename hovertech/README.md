# Hovertech Digital Solution

Laravel 10 landing page plus CMS admin for `hovertech.my.id`, with MySQL, Docker, and Traefik HTTPS routing.

## Local or VPS Setup

1. Copy environment file:

```bash
cp .env.example .env
```

2. Edit `.env` and set secure values:

```env
APP_URL=https://hovertech.my.id
TRAEFIK_HOST=hovertech.my.id
ACME_EMAIL=admin@hovertech.my.id
DB_PASSWORD=use_a_strong_password
MYSQL_ROOT_PASSWORD=use_a_strong_root_password
ADMIN_EMAIL=admin@hovertech.my.id
ADMIN_PASSWORD=use_a_strong_admin_password
```

3. Point DNS `A` record:

```text
hovertech.my.id -> VPS public IP
```

4. Start the stack:

```bash
docker-compose up -d --build
```

The app container runs `php artisan migrate --force` and `php artisan db:seed --force` on startup.

## URLs

- Website: `https://hovertech.my.id`
- CMS: `https://hovertech.my.id/admin`

## CMS Login

Use `ADMIN_EMAIL` and `ADMIN_PASSWORD` from `.env`.

## Notes

- Traefik automatically requests Let's Encrypt SSL certificates.
- MySQL data is stored in the `mysql_data` Docker volume.
- Laravel storage is stored in the `app_storage` Docker volume.
