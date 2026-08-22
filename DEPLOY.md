# Deployment Guide — I Spy Wedding Uploader

Production runs on a Hostinger VPS via Docker Compose, fronted by **Traefik**
(reverse proxy + automatic Let's Encrypt SSL) and Cloudflare (DNS + proxy,
SSL mode: Full).

- Live URL: https://ispy.jhands.tech
- Project path on VPS: `/root/i-spy-card-wedding-uploader`
- Repo: https://github.com/saintjhan/i-spy-card-wedding-uploader

---

## One-time server setup (already done — for reference only)

These steps only apply when setting this project up on a **brand new**
server, or recovering from a from-scratch clone. They should **not** be
needed on routine deploys.

1. Clone the repo:
   ```bash
   cd /root
   git clone https://github.com/saintjhan/i-spy-card-wedding-uploader.git
   cd i-spy-card-wedding-uploader
   ```
2. Create `.env` from `.env.example` and fill in real values:
   - `APP_URL=https://ispy.jhands.tech`
   - `APP_DEBUG=false`
   - `WEDDING_ADMIN_PASSWORD=<real password>`
   - `N8N_WEBHOOK_URL`, `N8N_CALLBACK_URL`, `N8N_SECRET` (must match the
     n8n workflow's HTTP nodes exactly)
   - Any `WEDDING_*` content fields (title, lead, description) —
     the ones in `.env.example` are placeholder/demo values.
   - **Watch for unquoted values containing spaces or commas with spaces**
     (e.g. `wongway studio`) — dotenv will fail to parse the whole file.
     Wrap any such value in quotes, or delete the line if the app has a
     safe default (check `config/*.php` for `env('KEY', 'default')`).
3. Add Traefik labels to the `nginx` service in `docker-compose.yml`
   (already present in this repo's compose file) — no `ports:` mapping
   needed, Traefik discovers the container via Docker labels and routes
   `ispy.jhands.tech` to it directly.
4. Build and start:
   ```bash
   docker compose up -d --build
   ```
5. **Install Composer dependencies on the host** — the `vendor/`
   directory created during the Docker *build* gets hidden by the
   `.:/var/www/html` bind mount at *runtime*, so it must be installed
   again against the host filesystem:
   ```bash
   docker compose exec app composer install --optimize-autoloader --no-dev
   ```
6. Generate app key, run migrations, link storage:
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan storage:link
   ```
7. **Fix ownership** — same bind-mount issue as step 5 affects file
   permissions. The image's `chown -R www-data:www-data storage
   bootstrap/cache` (baked in at build time) gets overridden by the
   host directory's ownership (root:root) once mounted. Fix once:
   ```bash
   docker compose exec app chown -R www-data:www-data storage bootstrap/cache
   docker compose exec app chmod -R 775 storage bootstrap/cache
   docker compose exec app chown www-data:www-data database database/database.sqlite
   docker compose exec app chmod 664 database/database.sqlite
   docker compose exec app chmod 775 database
   ```
8. Restart the `queue` worker if it crashed earlier due to any of the
   above (check with `docker compose ps -a`):
   ```bash
   docker compose up -d queue
   ```

**Why steps 5 and 7 matter:** anything created or `chown`'d *during
the Docker image build* only exists in the image layer. The
`.:/var/www/html` bind mount in `docker-compose.yml` replaces that
directory with the **host's** copy at container start — so `vendor/`
(created by build-time `composer install`) and correct ownership on
`storage/`, `bootstrap/cache/`, and `database/` (set by build-time
`chown`) both get wiped out by the mount unless done again against
the host directly, after the containers are up.

---

## Routine deploy (pulling new changes)

Most updates only need:
```bash
cd /root/i-spy-card-wedding-uploader
git pull
docker compose up -d --build
```

Add extra steps **only if relevant**:

| Change type                          | Extra command needed                                                |
|---------------------------------------|-----------------------------------------------------------------------|
| New Composer package added            | `docker compose exec app composer install --optimize-autoloader --no-dev` |
| New database migration added          | `docker compose exec app php artisan migrate --force`                |
| `.env` value changed                  | `docker compose up -d` (recreates containers to pick up new env)      |
| Ownership/permissions issue reappears | Re-run the chown/chmod block from step 7 above (should be rare — see below) |

**You should NOT need to re-run the chown/chmod fix on every deploy.**
It's a one-time fix for files/directories that already exist with
correct ownership on the host afterward. `git pull` only changes file
*contents*, not ownership of already-existing directories. The fix
only needs repeating if `database/database.sqlite` is ever deleted
and recreated from scratch (e.g. via `migrate:fresh`), since the new
file would be owned by whichever user ran that command.

---

## Useful diagnostics

```bash
# Container status (including crashed/exited ones)
docker compose ps -a

# Fresh logs only (skip old history)
docker compose logs -f --tail 0 <service>

# Laravel's own error log (most useful for 500 errors)
docker compose exec app tail -100 storage/logs/laravel.log

# Confirm the site is actually responding
curl -I https://ispy.jhands.tech

# Traefik's certificate/routing activity
docker logs $(docker ps -qf "name=traefik") --since 5m
```

## Known gotchas encountered during initial deploy

1. **`composer.lock` requires PHP 8.4+** even though `composer.json`
   says `^8.3` — the Dockerfile's base image must be `php:8.4-fpm`,
   not `8.3-fpm`.
2. **`pdo_sqlite` needs `libsqlite3-dev`** in the Dockerfile's
   `apt-get install` line, or the PHP extension build fails.
3. **Port 80 conflicts** if another reverse proxy (Traefik) already
   owns it on the host — don't map `ports: "80:80"` on this project's
   nginx service; use Traefik labels instead so it can share the host
   with other projects.
4. **`ispy.jhands.tech` was a Cloudflare Tunnel record** pointing at a
   local dev machine (leftover from local development, likely used in
   place of ngrok) — had to be changed to a plain **A record** pointing
   at the VPS IP for Traefik's Let's Encrypt HTTP challenge to work.
