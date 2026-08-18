<?php

namespace Tests\Feature;

use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAlbumTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_theme_page_is_grouped_into_presets_and_customization_sections(): void
    {
        $response = $this->withSession(['album_admin' => ['default' => true]])
            ->get('/admin/themes');

        $response->assertOk()
            ->assertSee('Guest page palette')
            ->assertSee('Presets')
            ->assertSee('Customize colors')
            ->assertSee('Current palette');
    }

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
