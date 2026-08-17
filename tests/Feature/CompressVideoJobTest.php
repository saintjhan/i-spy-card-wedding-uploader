<?php

namespace Tests\Feature;

use App\Jobs\CompressVideoJob;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompressVideoJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_compression_publishes_mp4_and_backs_up_original(): void
    {
        Storage::fake('public');
        Process::fake();

        Storage::disk('public')->put('original_videos/Cameron_abc123_clip.mov', 'fake video bytes');

        $photo = Photo::create([
            'guest_name' => 'Cameron',
            'disk_path' => null,
            'original_video_path' => 'original_videos/Cameron_abc123_clip.mov',
            'extension' => 'mov',
            'type' => 'video',
            'icon' => 'fa-solid fa-user-ninja fa-lg',
            'converted' => false,
        ]);

        // Process::fake() doesn't actually run ffmpeg or create the output
        // file, so simulate ffmpeg having written it before the job checks.
        Storage::disk('public')->put('savedimages/Cameron_abc123_clip.mp4', 'compressed bytes');

        (new CompressVideoJob($photo))->handle();

        $photo->refresh();

        $this->assertTrue($photo->converted);
        $this->assertSame('savedimages/Cameron_abc123_clip.mp4', $photo->disk_path);
        $this->assertSame('mp4', $photo->extension);

        // Original was moved into the backup folder, not left in original_videos/.
        Storage::disk('public')->assertMissing('original_videos/Cameron_abc123_clip.mov');
        Storage::disk('public')->assertExists('original_backups/Cameron_abc123_clip.mov');
    }

    public function test_failed_compression_falls_back_to_publishing_the_original(): void
    {
        Storage::fake('public');
        Process::fake([
            '*' => Process::result(errorOutput: 'ffmpeg: command not found', exitCode: 127),
        ]);

        Storage::disk('public')->put('original_videos/Duta_xyz789_clip.mp4', 'raw video bytes');

        $photo = Photo::create([
            'guest_name' => 'Duta',
            'disk_path' => null,
            'original_video_path' => 'original_videos/Duta_xyz789_clip.mp4',
            'extension' => 'mp4',
            'type' => 'video',
            'icon' => 'fa-solid fa-headphones fa-lg',
            'converted' => false,
        ]);

        (new CompressVideoJob($photo))->handle();

        $photo->refresh();

        $this->assertTrue($photo->converted);
        $this->assertSame('savedimages/Duta_xyz789_clip.mp4', $photo->disk_path);
        Storage::disk('public')->assertExists('savedimages/Duta_xyz789_clip.mp4');
    }
}
