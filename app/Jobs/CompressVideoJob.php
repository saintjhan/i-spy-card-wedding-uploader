<?php

namespace App\Jobs;

use App\Models\Photo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

/**
 * Compresses a guest's freshly uploaded video into an efficient MP4 and
 * publishes it into savedimages/. This replaces the original project's
 * HandBrakeCLI + handbrake.sh polling script with a proper Laravel queue
 * job, driven by ffmpeg (much easier to install than HandBrakeCLI) via
 * Laravel's own Process facade.
 */
class CompressVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 1800; // 30 minutes, generous for large wedding videos

    public function __construct(public Photo $photo) {}

    public function handle(): void
    {
        $disk = Storage::disk('public');

        $originalPath = $disk->path($this->photo->original_video_path);
        $outputFileName = pathinfo($this->photo->original_video_path, PATHINFO_FILENAME).'.mp4';
        $outputRelativePath = 'savedimages/'.$outputFileName;
        $outputPath = $disk->path($outputRelativePath);

        $disk->makeDirectory('savedimages');

        $ffmpeg = config('wedding.ffmpeg_binary', 'ffmpeg');

        // Roughly mirrors the original "Fast 480p30" HandBrake preset:
        // scale down to 480p tall (even width, aspect preserved), H.264 +
        // AAC. Process::run() takes an array of arguments, so nothing here
        // goes through a shell — the comma inside min(480,ih) still needs
        // ffmpeg's own filtergraph escaping (commas separate filter args).
        $result = Process::timeout($this->timeout)->run([
            $ffmpeg,
            '-y',
            '-i', $originalPath,
            '-vf', 'scale=-2:min(480\,ih)',
            '-r', '30',
            '-c:v', 'libx264',
            '-preset', 'fast',
            '-crf', '23',
            '-c:a', 'aac',
            '-b:a', '128k',
            '-movflags', '+faststart',
            $outputPath,
        ]);

        if ($result->failed()) {
            Log::error('Video compression failed for photo #'.$this->photo->id, [
                'error' => $result->errorOutput(),
            ]);

            // Fall back to publishing the original, uncompressed file so the
            // guest's upload isn't silently lost if ffmpeg is unavailable.
            $fallbackName = basename($this->photo->original_video_path);
            $disk->copy($this->photo->original_video_path, 'savedimages/'.$fallbackName);

            $this->photo->update([
                'disk_path' => 'savedimages/'.$fallbackName,
                'extension' => pathinfo($fallbackName, PATHINFO_EXTENSION),
                'converted' => true,
            ]);

            return;
        }

        $this->photo->update([
            'disk_path' => $outputRelativePath,
            'extension' => 'mp4',
            'converted' => true,
        ]);

        // Match the original handbrake.sh behaviour: once compressed, move
        // the untouched original out of original_videos/ into a backup
        // folder rather than leaving it there indefinitely.
        $disk->makeDirectory('original_backups');
        $disk->move(
            $this->photo->original_video_path,
            'original_backups/'.basename($this->photo->original_video_path)
        );
    }
}
