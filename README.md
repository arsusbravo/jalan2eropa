# Jalan2Eropa

Laravel 13 app: Blade public site, Inertia + React admin, MySQL.

## Local development

### With Herd

Unchanged: the site runs at `https://jalan2eropa.test` using your own `.env`.

```sh
npm run dev      # hot reload
npm run build    # public/build is not in Git, so run this once after a fresh clone
php artisan test --compact
```

### With Docker

Separate from Herd: own project name, own MySQL, own `vendor`, `node_modules` and `public/hot`.

```sh
docker compose -f compose.dev.yaml up --build        # site: http://localhost:8088, Vite: 5174
docker compose -f compose.dev.yaml exec app php artisan db:seed   # optional: sample data
docker compose -f compose.dev.yaml exec app php artisan tinker
docker compose -f compose.dev.yaml down              # stop
docker compose -f compose.dev.yaml down -v           # stop and delete the dev database
```

Other ports: `DEV_APP_PORT=9000 DEV_VITE_PORT=9001 docker compose -f compose.dev.yaml up`.

Always pass `-f compose.dev.yaml` locally. `compose.yml` is the production file.

## Production

Runs behind a separate Traefik v3 (external network `proxy`) with the shared MySQL 8.4 (external network `db`). The app needs no queue worker and no scheduler.

First deploy:

```sh
./add-site.sh jalan2eropa arsusbravo/jalan2eropa jalan2eropa.com
```

Settings live in `/srv/apps/jalan2eropa/.env`; see [.env.production.example](.env.production.example). Every push to `main` triggers `.github/workflows/deploy.yml`.

Day to day, in `/srv/apps/jalan2eropa`:

```sh
docker compose up -d --build            # deploy / apply code or .env changes
docker compose ps                       # status and health
docker compose logs -f app              # logs
docker compose exec app php artisan migrate:status
docker compose exec app php artisan down    # maintenance mode on
docker compose exec app php artisan up      # maintenance mode off
```

On every start the container runs pending migrations (`migrate --force`), links `public/storage` and caches config, routes and views. It never seeds. `db:seed`, `db:wipe`, `migrate:fresh`, `migrate:refresh`, `migrate:reset` and `migrate:rollback` are blocked when `APP_ENV=production`.

Uploads live in the `storage` volume and survive deploys. **Never run `docker compose down -v` in production: it deletes that volume.** Because it is a volume, images added to `storage/app/public` in Git after the first deploy do not appear in it by themselves; upload them through the admin.

## Moving the data from the old server

Replace `<DB_NAME>` with the database created for this site on the new server.

Take a backup you can go back to, and keep every dump outside the project folder. It contains personal data.

**1. Put the old site in maintenance mode**, so nothing changes after the dump. On the old server, in the old project folder:

```sh
php artisan down
```

**2. Dump the old database.** On the old server:

```sh
mysqldump --single-transaction --routines --events --default-character-set=utf8mb4 \
  -u <OLD_DB_USER> -p <OLD_DB_NAME> > ~/dump.sql
```

Copy `dump.sql` to the home directory on the new server (`scp`), not into `/srv/apps`.

**3. Stop the app container on the new server**, so it cannot write or migrate during the import:

```sh
cd /srv/apps/jalan2eropa
docker compose stop app
```

**4. Import.** The target database must be **empty**. If the app has been started even once, it already created its tables. A dump without `DROP TABLE IF EXISTS` (a default phpMyAdmin export, for example) then fails with `ERROR 1050 ... already exists`, and a dump with it can still leave unrelated tables behind.

Check that it is empty (no output means empty):

```sh
docker exec mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -N -e "SHOW TABLES" <DB_NAME>'
```

If it lists tables, **and you are certain `<DB_NAME>` is the new, not yet used database**, empty it. This deletes everything in it:

```sh
docker exec mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -e "DROP DATABASE <DB_NAME>; CREATE DATABASE <DB_NAME> CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"'
```

Then import:

```sh
docker exec -i mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot <DB_NAME>' < ~/dump.sql
```

**5. Start the app.** The dump includes the `migrations` table, so only migrations newer than the dump run:

```sh
docker compose up -d --build
docker compose logs app | grep -A5 "Running migrations"
```

**6. Copy the old `storage/app` files into the `storage` volume.** On the old server, in the old project folder:

```sh
tar -czf ~/storage-app.tar.gz -C storage/app .
```

Copy it to the home directory on the new server, then:

```sh
cd /srv/apps/jalan2eropa
docker compose run --rm --no-deps -T --user root --entrypoint sh app -c \
  'tar -xzf - -C storage/app && chown -R www-data:www-data storage/app' < ~/storage-app.tar.gz
```

Files with the same name are overwritten by the old server's version; other files are kept.

**7. Compare row counts.** Run this query on both servers; the numbers must match:

```sql
SELECT 'users' AS tbl, COUNT(*) AS n FROM users
UNION ALL SELECT 'countries', COUNT(*) FROM countries
UNION ALL SELECT 'cities', COUNT(*) FROM cities
UNION ALL SELECT 'content', COUNT(*) FROM content
UNION ALL SELECT 'pages', COUNT(*) FROM pages
UNION ALL SELECT 'affiliates', COUNT(*) FROM affiliates
UNION ALL SELECT 'affiliate_destinations', COUNT(*) FROM affiliate_destinations
UNION ALL SELECT 'hotels', COUNT(*) FROM hotels
UNION ALL SELECT 'hotels_no_countries', COUNT(*) FROM hotels_no_countries
UNION ALL SELECT 'tours', COUNT(*) FROM tours
UNION ALL SELECT 'planner', COUNT(*) FROM planner
UNION ALL SELECT 'planner_route', COUNT(*) FROM planner_route
UNION ALL SELECT 'planner_stays', COUNT(*) FROM planner_stays
UNION ALL SELECT 'migrations', COUNT(*) FROM migrations;
```

On the new server:

```sh
docker exec -i mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -t <DB_NAME>' <<'SQL'
-- paste the query above here
SQL
```

`migrations` may be higher on the new server if newer migrations ran in step 5.

When everything checks out, delete `dump.sql` and `storage-app.tar.gz` from both servers.

## Running a test copy

The app has no scheduled tasks, queued jobs, payments or incoming webhooks. In the test copy's `.env`:

- `MAIL_MAILER=log` so password reset and verification emails are not sent.
- Use a different `DB_DATABASE`, `SITE` and `DOMAIN` from the live site.
- Google Analytics is hardcoded in `resources/views/components/layouts/site.blade.php`; there is no env switch. Keep the test copy private or remove the tag on that copy, or visits are counted as live traffic.
- Affiliate links and Travelpayouts widgets are live. Don't click or book through them on a test copy.
