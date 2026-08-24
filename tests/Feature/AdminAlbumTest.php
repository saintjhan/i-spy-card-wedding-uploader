<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\WeddingSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminAlbumTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_album_home_button_uses_the_current_theme_colors(): void
    {
        WeddingSetting::create([
            'wedding_slug' => 'default',
            'theme_name' => 'Custom',
            'theme_primary' => '#123456',
            'theme_accent' => '#abcdef',
            'theme_background' => '#fefefe',
        ]);

        $this->get('/guests-album')
            ->assertOk()
            ->assertSee('background: var(--admin-primary)', false)
            ->assertSee('border-color: var(--admin-accent)', false);
    }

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
            ->assertSee('img/favicon/favicon.ico', false)
            ->assertSee('\\/mission\\/photo\\/'.$photo->id.'?', false)
            ->assertSee('signature=', false)
            ->assertDontSee('http://', false)
            ->assertDontSee('/storage/savedimages/album.jpg', false);

        $mediaUrl = URL::temporarySignedRoute(
            'mission.photo',
            now()->addHour(),
            ['photo' => $photo->id],
            false,
        );

        $this->get($mediaUrl)->assertOk();
    }

    public function test_admin_album_paginates_guest_folders(): void
    {
        foreach (range(0, 12) as $index) {
            Photo::create([
                'wedding_slug' => 'default',
                'guest_name' => 'Guest '.$index,
                'guest_token' => 'guest-token-'.$index,
                'disk_path' => 'savedimages/guest-'.$index.'.jpg',
                'extension' => 'jpg',
                'type' => 'image',
                'icon' => 'fa-solid fa-user',
                'converted' => true,
            ]);
        }

        $response = $this->withSession(['album_admin' => ['default' => true]])
            ->get('/admin');

        $response->assertOk()
            ->assertSee('Page 1 of 2')
            ->assertSee('Next');
    }

    public function test_flagged_media_is_grouped_in_the_blocked_folder(): void
    {
        $photo = Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Flagged Guest',
            'guest_token' => 'flagged-token',
            'disk_path' => 'savedimages/flagged.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        $photo->aiAnalysis()->create([
            'status' => 'completed',
            'safety_status' => 'unsafe',
        ]);

        $this->withSession(['album_admin' => ['default' => true]])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Blocked')
            ->assertDontSee('aria-disabled="true"', false);
    }
}
