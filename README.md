# Guest Photo Wedding Uploader — Laravel Edition

A Laravel 13 rebuild of [Bamuel's Guest Photo Wedding Uploader](https://github.com/Bamuel/Guest-Photo-Wedding-Uploader).
Guests open a page, type their name, and drag in photos/videos from the
reception — everyone sees a live, auto-updating masonry gallery.

This isn't just a lift-and-shift of the three original PHP files — it's
restructured around Eloquent, migrations, form requests, and a queued job,
so it behaves like a normal Laravel app rather than a script that scans a
folder on every request.

## What changed vs. the original, and why

| Original (plain PHP) | This version | Why |
|---|---|---|
| `config.json` read by hand in every script | `config/wedding.php`, overridable via `.env` | Standard Laravel config, cacheable, no manual JSON parsing |
| `index.php` | `HomeController` + `resources/views/welcome.blade.php` | MVC separation, Blade escaping |
| `upload.php` | `PhotoUploadController` + `StorePhotoUploadRequest` | Real validation (extension/size/required) with proper 422 JSON errors instead of hand-rolled `in_array()` checks |
| `load_images.php` scanning `savedimages/` on every poll, guessing filenames | `PhotoController` reading an eloquent `photos` table | O(1) DB query instead of `scandir()` + `filesize()` + string-parsing filenames every second |
| Guest name → icon via nested `if/else` on JSON arrays | `App\Services\GuestIconResolver` reading `config('wedding.icon_groups')` | Same behavior, testable, one place to edit |
| `handbrake.sh` shell script polled by a second Docker container every 60s via `flock` | `App\Jobs\CompressVideoJob`, a proper queued job dispatched the instant a video is uploaded | No more "wait up to 60s for the cron-ish loop to notice the file"; uses `ffmpeg` (present almost everywhere) instead of `HandBrakeCLI` |
| Files identified only by parsing their filename (`Name_uniqid_original.ext`) | A `photos` table row per upload (`guest_name`, `type`, `icon`, `converted`, timestamps) | Filenames are just storage detail now, not the database |

Everything guests actually experience is preserved:

- Same page layout, Bootstrap theme, `bootstrap-fileinput` uploader, and
  Masonry gallery JS (kept close to verbatim, just pointed at the new JSON
  routes).
- Same 1-second polling gallery feed.
- Same name sanitisation (strip everything except letters/numbers/spaces,
  then title-case) and "Anonymous" fallback.
- Same name → Font Awesome icon groups (ninja/doctor/injured/photographers/dj),
  now editable via `.env` instead of hand-editing JSON.
- Same "upload video → compress in the background → appears once ready"
  flow, including the Apple-device workaround that shows videos as `<img>`
  on iPhone/iPad.
- Same 80MB default upload limit and allowed extension list.

## Requirements

- PHP 8.3+
- Composer
- `ffmpeg` on the server/container **if** you want video compression
  (`WEDDING_COMPRESS_VIDEOS=true`, the default). Set it to `false` to skip
  compression and publish uploaded videos as-is.
- SQLite (default, zero setup) or MySQL/Postgres if you prefer.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # already created for you in this zip
php artisan migrate
php artisan storage:link            # publishes storage/app/public to public/storage
```

Run the app:

```bash
php artisan serve
```

Run the queue worker in a second terminal (required for video compression
— without this, videos stay "pending" forever):

```bash
php artisan queue:work
```

In production, run `queue:work` under Supervisor (or `php artisan queue:listen`
during development, which auto-picks-up code changes).

## Configuration

Edit `.env` (see `.env.example`) or `config/wedding.php` directly:

- `WEDDING_TITLE`, `WEDDING_LEAD`, `WEDDING_DESCRIPTION`, `WEDDING_DESCRIPTION_2`,
  `WEDDING_BANNER` — page copy and banner image (replaces `config.json`'s
  `title`/`lead`/`description`/`description2`/`imageBanner`).
- `WEDDING_MAX_UPLOAD_KB` — per-file size limit (default 80MB, same as original).
- `WEDDING_COMPRESS_VIDEOS` / `WEDDING_FFMPEG_BINARY` — toggle and locate
  the video compression step.
- `WEDDING_GROUP_*` — comma-separated guest names per icon group. Add a new
  group by adding an entry to the `icon_groups` array in `config/wedding.php`.

## How uploads flow

1. `bootstrap-fileinput` on the page uploads each selected file individually
   to `POST /upload`.
2. `StorePhotoUploadRequest` validates the file (required, allowed
   extensions, size limit) and returns `422` JSON on failure — the fileinput
   widget shows this inline, same as the original's `{status: 'error'}` replies.
3. `PhotoUploadController` sanitises/title-cases the guest name, resolves
   their icon via `GuestIconResolver`, and:
   - **Images** are stored straight into `storage/app/public/savedimages`
     and the `photos` row is created with `converted = true` — visible on
     the very next gallery poll.
   - **Videos** are stored into `storage/app/public/original_videos`, a
     `photos` row is created with `converted = false` (so it's invisible in
     the gallery for now), and `CompressVideoJob` is dispatched onto the
     queue.
4. `CompressVideoJob` runs `ffmpeg` to scale/compress the video into
   `storage/app/public/savedimages`, then flips `converted = true`. If
   `ffmpeg` isn't installed or the conversion fails, it falls back to
   publishing the original file untouched rather than losing the upload.
5. The front-end polls `GET /photos` every second; it only returns rows
   where `converted = true`, in newest-first order — same contract as the
   original `load_images.php` JSON shape, plus a ready-to-use `url` field.

## Project layout

```
app/
  Http/Controllers/HomeController.php        GET /  (renders the page)
  Http/Controllers/PhotoUploadController.php POST /upload
  Http/Controllers/PhotoController.php       GET /photos (gallery JSON feed)
  Http/Requests/StorePhotoUploadRequest.php  Validation + name sanitising
  Jobs/CompressVideoJob.php                  ffmpeg compression, queued
  Models/Photo.php
  Services/GuestIconResolver.php             Name → Font Awesome icon
config/wedding.php                           Replaces config.json
database/migrations/..._create_photos_table.php
resources/views/welcome.blade.php            Upload form + gallery page
routes/web.php
tests/Feature/PhotoUploadTest.php            Upload, gallery, icon groups, validation
tests/Feature/CompressVideoJobTest.php       ffmpeg success path + failure fallback
```

## Deploying with Docker

The original repo's `docker-compose.yml` ran two containers: Apache+PHP, and
a HandBrake container polling a shared volume every 60 seconds. This zip
includes a replacement `docker-compose.yml` + `.docker/php/Dockerfile` +
`.docker/nginx/default.conf` with three services instead:

- `app` — PHP-FPM, with `ffmpeg` installed (replaces HandBrakeCLI)
- `nginx` — serves the app on port 80
- `queue` — runs `php artisan queue:work`, so `CompressVideoJob` actually
  gets processed. This replaces the old HandBrake container + polling loop.

```bash
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link
```

Uploaded files persist in the `storage_data` named volume, shared between
`app`, `nginx`, and `queue`.

## Tests

```bash
php artisan test
```

Covers: page loads, image upload → appears in gallery, video upload →
dispatches the compression job and stays hidden until converted, invalid
extensions are rejected with 422, blank names fall back to "Anonymous", and
`CompressVideoJob` itself — both the successful ffmpeg path (publishes the
mp4, backs up the original) and the failure fallback (ffmpeg missing/errors
→ publishes the original file untouched instead of losing the upload).
