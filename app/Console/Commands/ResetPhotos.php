<?php

namespace App\Console\Commands;

use App\Models\Photo;
use App\Models\PhotoAiAnalysis;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Wipes every uploaded photo/video, its AI analysis, and the files on
 * disk, then resets the photos table's auto-increment back to 1.
 *
 * Intended as a one-off "reset for production" tool run manually
 * before a wedding goes live (or between test runs) — not something
 * wired into any automated schedule or route.
 */
class ResetPhotos extends Command
{
    protected $signature = 'photos:reset
        {--wedding= : Only reset photos for this wedding slug. Omit to reset all weddings.}
        {--force : Skip the confirmation prompt (required to run in production).}';

    protected $description = 'Delete all photos, AI analyses, and uploaded files, and reset the photos table id back to 1';

    public function handle(): int
    {
        $wedding = $this->option('wedding');

        $count = Photo::query()
            ->when($wedding, fn ($q) => $q->where('wedding_slug', $wedding))
            ->count();

        $label = $wedding ? "wedding \"{$wedding}\"" : 'ALL weddings';

        if (! $this->option('force')) {
            $confirmed = $this->confirm(
                "This will permanently delete {$count} photo(s)/video(s) (and their AI analyses and files on disk) for {$label}. Continue?",
                false
            );

            if (! $confirmed) {
                $this->info('Aborted. Nothing was deleted.');

                return self::SUCCESS;
            }
        }

        // Wipe DB rows first (photo_ai_analyses cascades via FK, but we
        // delete explicitly too so this works even if a driver doesn't
        // enforce the cascade, e.g. SQLite without foreign_keys pragma).
        DB::transaction(function () use ($wedding) {
            $photoIds = Photo::query()
                ->when($wedding, fn ($q) => $q->where('wedding_slug', $wedding))
                ->pluck('id');

            PhotoAiAnalysis::query()->whereIn('photo_id', $photoIds)->delete();

            Photo::query()
                ->when($wedding, fn ($q) => $q->where('wedding_slug', $wedding))
                ->delete();

            // Only safe to reset the id counter back to 1 when we just
            // wiped every wedding's photos, otherwise remaining rows
            // from other weddings would collide with reused ids.
            if (! $wedding) {
                $this->resetAutoIncrement();
            }
        });

        // Wipe the actual files. Keep the directories themselves (and
        // their `.gitignore` placeholders) so Laravel doesn't need to
        // recreate them on the next upload.
        $disk = Storage::disk('public');

        foreach (['savedimages', 'original_videos', 'original_backups'] as $dir) {
            foreach ($disk->allFiles($dir) as $file) {
                // allFiles() doesn't skip dotfiles, so without this check
                // the placeholder .gitignore that keeps this directory in
                // git gets deleted along with the real uploads.
                if (basename($file) === '.gitignore') {
                    continue;
                }

                $disk->delete($file);
            }
        }

        $this->info("Done. Deleted {$count} photo(s)/video(s) for {$label} and their files.");

        if (! $wedding) {
            $this->info('The photos table id counter has been reset — the next upload will be id 1.');
        }

        return self::SUCCESS;
    }

    /**
     * Reset the photos table's auto-increment counter back to 1.
     *
     * Driver-aware because this app runs on SQLite locally/by default
     * but may run on MySQL/Postgres in production (see config/database.php).
     */
    private function resetAutoIncrement(): void
    {
        $driver = DB::connection()->getDriverName();

        match ($driver) {
            'sqlite' => DB::table('sqlite_sequence')->where('name', 'photos')->delete(),
            'mysql' => DB::statement('ALTER TABLE photos AUTO_INCREMENT = 1'),
            'pgsql' => DB::statement("SELECT setval(pg_get_serial_sequence('photos', 'id'), 1, false)"),
            default => $this->warn("Unrecognised database driver \"{$driver}\" — id counter was not reset."),
        };
    }
}