<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\PhotoAiAnalysis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_album_thumbnails_only_use_the_latest_two_images(): void
    {
        $oldImage = $this->createVerifiedPhoto('old.jpg', 'image');
        $video = $this->createVerifiedPhoto('latest.mp4', 'video');
        $newImage = $this->createVerifiedPhoto('new.jpg', 'image');

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('/mission/photo/'.$oldImage->id, false)
            ->assertSee('/mission/photo/'.$newImage->id, false)
            ->assertDontSee('/mission/photo/'.$video->id, false);
    }

    private function createVerifiedPhoto(string $path, string $type): Photo
    {
        $photo = Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Guest',
            'disk_path' => 'savedimages/'.$path,
            'extension' => pathinfo($path, PATHINFO_EXTENSION),
            'type' => $type,
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        PhotoAiAnalysis::create([
            'photo_id' => $photo->id,
            'safety_status' => 'safe',
            'challenge_met' => true,
        ]);

        return $photo;
    }
}
