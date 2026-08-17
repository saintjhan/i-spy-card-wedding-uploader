<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhotoUploadRequest;
use App\Jobs\CompressVideoJob;
use App\Models\Photo;
use App\Jobs\AnalyzePhotoWithN8nJob;
use App\Services\GuestIconResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class PhotoUploadController extends Controller
{
    public function store(StorePhotoUploadRequest $request): JsonResponse
    {
        $guestToken = $request->string('guest_token')->toString();
        $guestName = Photo::query()
            ->where('wedding_slug', 'default')
            ->where('guest_token', $guestToken)
            ->value('guest_name') ?? $request->cleanedGuestName();
        $challengeKey = $request->string('challenge_key')->toString();
        $challengeKeys = collect(config('wedding.scavenger_hunt.items', []))
            ->pluck('key');

        abort_unless($challengeKeys->contains($challengeKey), 422, 'Unknown mission.');
        $file = $request->file('files');
        $extension = strtolower($file->getClientOriginalExtension());

        $isVideo = in_array($extension, config('wedding.allowed_video_extensions'), true);

        // Unique filename, same pattern as the original: Name_uniqid_original.ext
        $fileName = $guestName . '_' . uniqid() . '_' . Str::slug(
            pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
        ) . '.' . $extension;

        $icon = GuestIconResolver::resolve($guestName);

        if ($isVideo && config('wedding.compress_videos')) {
            // Store the untouched upload; a queued job will compress it
            // into savedimages/ and the gallery will pick it up once done.
            $originalPath = $file->storeAs('original_videos', $fileName, 'public');

            $photo = Photo::create([
                'wedding_slug' => 'default',
                'guest_name' => $guestName,
                'guest_token' => $guestToken,
                'challenge_key' => $challengeKey,
                'caption' => $request->string('caption')->trim()->toString() ?: null,
                'disk_path' => null,
                'original_video_path' => $originalPath,
                'extension' => $extension,
                'type' => 'video',
                'icon' => $icon,
                'converted' => false,
            ]);

            CompressVideoJob::dispatch($photo);
        } else {
            $path = $file->storeAs('savedimages', $fileName, 'public');

            $photo = Photo::create([
                'wedding_slug' => 'default',
                'guest_name' => $guestName,
                'guest_token' => $guestToken,
                'challenge_key' => $challengeKey,
                'caption' => $request->string('caption')->trim()->toString() ?: null,
                'disk_path' => $path,
                'extension' => $extension,
                'type' => $isVideo ? 'video' : 'image',
                'icon' => $icon,
                'converted' => true,
            ]);

            if (config('ai.enabled') && $photo->type === 'image') {
                $photo->aiAnalysis()->firstOrCreate(
                    [],
                    [
                        'status' => 'pending',
                    ]
                );

                AnalyzePhotoWithN8nJob::dispatch($photo->id);
            }
        }

        $score = Photo::query()
            ->where('wedding_slug', 'default')
            ->where('guest_token', $guestToken)
            ->whereNotNull('challenge_key')
            ->whereNotNull('disk_path')
            ->where('converted', true)
            ->where(function ($query) {
                $query
                    ->where('type', 'video')
                    ->orWhere(function ($query) {
                        $query
                            ->where('type', 'image')
                            ->whereHas('aiAnalysis', function ($ai) {
                                // Only challenge_met and safety_status gate the score.
                                // Quality signals (blur, darkness, exposure, screenshot,
                                // relevance) are unreliable in real reception conditions
                                // and this game isn't meant to be strictly competitive —
                                // they're still recorded on the analysis row for the
                                // admin album, they just don't block a guest's point.
                                $ai->where('status', 'completed')
                                    ->where('challenge_met', true)
                                    ->where('safety_status', 'safe');
                            });
                    });
            })
            ->distinct('challenge_key')
            ->count('challenge_key');

        return response()->json([
            'status' => 'success',
            'message' => 'Scene captured',
            'photo_id' => $photo->id,
            'score' => $score,
        ]);
    }
}