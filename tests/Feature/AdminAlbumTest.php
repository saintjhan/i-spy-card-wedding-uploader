<?php

namespace Tests\Feature;

use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAlbumTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_album_uses_signed_media_urls_for_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('savedimages/album.jpg', 'image contents');

        $photo = Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Album Guest',
            'disk_path' => 'savedimages/album.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        $response = $this->withSession(['album_admin' => ['default' => true]])
            ->get('/admin');

        $response->assertOk()
            ->assertSee('\\/mission\\/photo\\/'.$photo->id.'?', false)
            ->assertSee('signature=', false)
            ->assertDontSee('/storage/savedimages/album.jpg', false);
    }
}
