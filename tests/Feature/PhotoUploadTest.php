<?php

namespace Tests\Feature;

use App\Jobs\CompressVideoJob;
use App\Models\Photo;
use App\Models\PhotoAiAnalysis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['ai.enabled' => false]);
    }

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Start the mission');
    }

    public function test_guest_can_upload_an_image_and_it_appears_in_the_gallery(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->createWithContent(
            'sunset.jpg',
            base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAf/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABAf/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPxB//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPxB//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxB//9k=')
        );

        $response = $this->post('/upload', [
            'name' => 'Cameron',
            'guest_token' => str_repeat('a', 64),
            'challenge_key' => 'grandpa-move',
            'files' => $file,
        ]);

        $response->assertOk()->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('photos', [
            'guest_name' => 'Cameron',
            'type' => 'image',
            'icon' => 'fa-solid fa-user-ninja fa-lg', // Cameron is in the "ninja" group
        ]);

        $photo = Photo::first();
        Storage::disk('public')->assertExists($photo->disk_path);

        $statusResponse = $this->getJson('/mission/status?guest_token='.str_repeat('a', 64));
        $statusResponse->assertOk()->assertJsonFragment(['challenge' => 'grandpa-move']);
    }

    public function test_uploading_a_video_dispatches_the_compression_job(): void
    {
        Storage::fake('public');
        Bus::fake();

        $file = UploadedFile::fake()->create('clip.mp4', 500, 'video/mp4');

        $this->post('/upload', [
            'name' => 'Duta',
            'guest_token' => str_repeat('b', 64),
            'challenge_key' => 'three-generations',
            'files' => $file,
        ])->assertOk();

        Bus::assertDispatched(CompressVideoJob::class);

        $this->assertDatabaseHas('photos', [
            'guest_name' => 'Duta',
            'type' => 'video',
            'converted' => false,
            'icon' => 'fa-solid fa-headphones fa-lg', // Duta is in the "dj" group
        ]);

        // Not converted yet, so it should not show up in the gallery feed.
        $this->getJson('/mission/status?guest_token='.str_repeat('b', 64))->assertJsonMissing(['challenge' => 'three-generations']);
    }

    public function test_video_only_counts_after_ai_verification_completes(): void
    {
        $token = str_repeat('v', 64);
        $photo = Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Video Guest',
            'guest_token' => $token,
            'challenge_key' => 'three-generations',
            'disk_path' => 'savedimages/video.mp4',
            'extension' => 'mp4',
            'type' => 'video',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        $photo->aiAnalysis()->create(['status' => 'processing']);

        $this->getJson('/mission/status?guest_token='.$token.'&photo_id='.$photo->id)
            ->assertOk()
            ->assertJsonPath('completed', []);

        PhotoAiAnalysis::query()->where('photo_id', $photo->id)->update([
            'status' => 'completed',
            'safety_status' => 'safe',
            'challenge_met' => true,
        ]);

        $this->getJson('/mission/status?guest_token='.$token.'&photo_id='.$photo->id)
            ->assertOk()
            ->assertJsonFragment(['challenge' => 'three-generations']);
    }

    public function test_invalid_file_extension_is_rejected(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('malware.exe', 10);

        $this->post('/upload', [
            'name' => 'Anon',
            'files' => $file,
        ], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_blank_name_falls_back_to_anonymous(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->createWithContent(
            'pic.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );

        $this->post('/upload', [
            'name' => '',
            'guest_token' => str_repeat('c', 64),
            'challenge_key' => 'three-smiles',
            'files' => $file,
        ])->assertOk();

        $this->assertDatabaseHas('photos', [
            'guest_name' => 'Anonymous',
            'icon' => 'fa-solid fa-user-secret fa-lg',
        ]);
    }

    public function test_wedding_gallery_only_contains_that_weddings_photos(): void
    {
        Photo::create([
            'wedding_slug' => 'sara-wedding',
            'guest_name' => 'Sara Guest',
            'disk_path' => 'savedimages/sara.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        Photo::create([
            'wedding_slug' => 'default',
            'guest_name' => 'Default Guest',
            'disk_path' => 'savedimages/default.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        $this->withSession(['album_admin' => ['sara-wedding' => true]])->getJson('/sara-wedding/photos')
            ->assertOk()
            ->assertJsonFragment(['userName' => 'Sara Guest'])
            ->assertJsonMissing(['userName' => 'Default Guest']);
    }

    public function test_gallery_can_request_only_newer_photos(): void
    {
        $first = Photo::create([
            'wedding_slug' => 'sara-wedding',
            'guest_name' => 'First Guest',
            'disk_path' => 'savedimages/first.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        Photo::create([
            'wedding_slug' => 'sara-wedding',
            'guest_name' => 'Second Guest',
            'disk_path' => 'savedimages/second.jpg',
            'extension' => 'jpg',
            'type' => 'image',
            'icon' => 'fa-solid fa-user',
            'converted' => true,
        ]);

        $this->withSession(['album_admin' => ['sara-wedding' => true]])->getJson('/sara-wedding/photos?after_id='.$first->id)
            ->assertOk()
            ->assertJsonFragment(['userName' => 'Second Guest'])
            ->assertJsonMissing(['userName' => 'First Guest']);
    }

    public function test_complete_album_requires_admin_login(): void
    {
        $this->getJson('/photos')->assertForbidden();

        $this->post('/admin', ['password' => 'change-me'])->assertRedirect();
        $this->get('/admin')->assertOk()->assertSee('Your <i>album</i>', false);
    }

    public function test_agent_name_cannot_change_after_the_first_upload(): void
    {
        Storage::fake('public');
        $token = str_repeat('d', 64);

        foreach ([['Benjamin', 'grandpa-move'], ['Different Name', 'three-smiles']] as [$name, $challenge]) {
            $this->post('/upload', [
                'name' => $name,
                'guest_token' => $token,
                'challenge_key' => $challenge,
                'files' => UploadedFile::fake()->createWithContent(
                    $challenge.'.jpg',
                    base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAf/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABAf/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPxB//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPxB//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxB//9k=')
                ),
            ])->assertOk();
        }

        $this->assertDatabaseCount('photos', 2);
        $this->assertDatabaseMissing('photos', ['guest_name' => 'Different Name']);
        $this->assertSame(2, Photo::where('guest_name', 'Benjamin')->count());
    }

    public function test_guests_with_the_same_name_are_separate_agents(): void
    {
        foreach ([['a', 'grandpa-move'], ['b', 'three-smiles']] as [$tokenCharacter, $challenge]) {
            $photo = Photo::create([
                'wedding_slug' => 'default',
                'guest_name' => 'Benjamin',
                'guest_token' => str_repeat($tokenCharacter, 64),
                'challenge_key' => $challenge,
                'disk_path' => 'savedimages/'.$tokenCharacter.'.jpg',
                'extension' => 'jpg',
                'type' => 'image',
                'icon' => 'fa-solid fa-user',
                'converted' => true,
            ]);

            $photo->aiAnalysis()->create([
                'status' => 'completed',
                'safety_status' => 'safe',
                'challenge_met' => true,
            ]);
        }

        $leaders = $this->getJson('/mission/status?guest_token='.str_repeat('a', 64))
            ->assertOk()->json('leaders');

        $this->assertCount(2, $leaders);
        $this->assertSame(['AAAA', 'BBBB'], collect($leaders)->pluck('agent_code')->sort()->values()->all());
        $this->assertSame(1, collect($leaders)->where('is_current', true)->count());
    }
}
