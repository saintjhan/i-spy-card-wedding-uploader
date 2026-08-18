<?php

namespace Tests\Feature;

use App\Jobs\AnalyzePhotoWithN8nJob;
use App\Jobs\CompressVideoJob;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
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
        Bus::fake();
        config(['ai.enabled' => true]);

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
        Bus::assertDispatched(AnalyzePhotoWithN8nJob::class, fn (AnalyzePhotoWithN8nJob $job): bool => $job->photoId === $photo->id);
    }

    public function test_failed_compression_falls_back_to_publishing_the_original(): void
    {
        Storage::fake('public');
        Bus::fake();
        config(['ai.enabled' => true]);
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
        Bus::assertDispatched(AnalyzePhotoWithN8nJob::class, fn (AnalyzePhotoWithN8nJob $job): bool => $job->photoId === $photo->id);
    }

    public function test_video_analysis_job_sends_video_media_to_n8n(): void
    {
        Storage::fake('public');
        Http::fake(['https://n8n.test/*' => Http::response(['accepted' => true])]);
        config([
            'ai.enabled' => true,
            'ai.n8n_webhook_url' => 'https://n8n.test/photo-analysis',
            'ai.n8n_secret' => 'test-secret',
        ]);

        Storage::disk('public')->put('savedimages/video.mp4', 'video bytes');
        $photo = Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Video Guest',
            'disk_path' => 'savedimages/video.mp4',
            'extension' => 'mp4',
            'type' => 'video',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        Storage::disk('public')->put('savedimages/frames/'.$photo->id.'/frame_01.jpg', 'frame bytes');

        (new AnalyzePhotoWithN8nJob($photo->id))->handle();

        Http::assertSent(fn ($request): bool => $request->data()['photo_id'] === $photo->id
            && $request->data()['media_type'] === 'video'
            && str_contains($request->data()['media_url'], '/storage/savedimages/video.mp4'));
    }

    protected function tearDown(): void
    {
        config(['ai.enabled' => false]);

        parent::tearDown();
    }
}
