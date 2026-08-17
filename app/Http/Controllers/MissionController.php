<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MissionController extends Controller
{
    /**
     * Return the current guest's mission status.
     */
    public function status(Request $request): JsonResponse
    {
        $request->validate([
            'guest_token' => ['required', 'string', 'size:64'],
            'photo_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $token = $request
            ->string('guest_token')
            ->toString();

        /*
         * A challenge is considered completed only when:
         *
         * 1. The upload belongs to this guest.
         * 2. The file is actually available.
         * 3. Videos are considered complete immediately because the
         *    current AI pipeline analyzes images only.
         *
         * Images must have a completed AI analysis and pass all
         * required AI checks, including challenge_met = true.
         */
        $own = Photo::query()
            ->where('wedding_slug', 'default')
            ->where('guest_token', $token)
            ->whereNotNull('disk_path')
            ->where('converted', true)
            ->where(function ($query) {
                $query
                    /*
                     * Videos don't currently go through AI analysis.
                     */
                    ->where('type', 'video')

                    /*
                     * Images must pass AI.
                     */
                    ->orWhere(function ($query) {
                        $query
                            ->where('type', 'image')
                            ->whereHas('aiAnalysis', function ($ai) {
                                // Only challenge_met and safety_status gate
                                // completion — quality signals are recorded
                                // but no longer block, see PhotoUploadController.
                                $ai
                                    ->where('status', 'completed')
                                    ->where('safety_status', 'safe')
                                    ->where('challenge_met', true);
                            });
                    });
            })
            ->latest()
            ->get();

        /*
         * Leaderboard should only count valid/completed challenges.
         */
        $leaders = Photo::query()
            ->where('wedding_slug', 'default')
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
                                // Only challenge_met and safety_status gate
                                // completion — quality signals are recorded
                                // but no longer block, see PhotoUploadController.
                                $ai
                                    ->where('status', 'completed')
                                    ->where('safety_status', 'safe')
                                    ->where('challenge_met', true);
                            });
                    });
            })
            ->selectRaw(
                'guest_token, guest_name, COUNT(DISTINCT challenge_key) as score'
            )
            ->groupBy('guest_token', 'guest_name')
            ->orderByDesc('score')
            ->orderBy('guest_name')
            ->limit(10)
            ->get();

        /*
         * Get the most recent upload for this guest.
         *
         * This may still be waiting for AI analysis or may have
         * failed the challenge.
         */
        $latestPhotoQuery = Photo::query()
            ->where('wedding_slug', 'default')
            ->where('guest_token', $token)
            ->whereNotNull('disk_path')
            ->where('converted', true);

        /*
         * When the frontend is checking a newly-created upload, use the
         * exact photo ID returned by the upload endpoint. This prevents a
         * different concurrent upload from being mistaken for the current
         * one.
         */
        if ($request->filled('photo_id')) {
            $latestPhotoQuery->whereKey(
                $request->integer('photo_id')
            );
        } else {
            $latestPhotoQuery->latest();
        }

        $latestPhoto = $latestPhotoQuery->first();

        $latestAnalysis = $latestPhoto?->aiAnalysis;

        return response()->json([
            /*
             * Challenges that have actually been completed.
             */
            'completed' => $own
                ->pluck('challenge_key')
                ->filter()
                ->unique()
                ->values(),

            /*
             * Valid photos belonging to this guest.
             *
             * IMPORTANT:
             *
             * Instead of returning /storage/...
             * we return a temporary signed Laravel URL.
             */
            'photos' => $own->map(fn (Photo $photo) => [
                'id' => $photo->id,

                'url' => $this->photoUrl($photo),

                'type' => $photo->type,
                'challenge' => $photo->challenge_key,
                'caption' => $photo->caption,
            ])->values(),

            /*
             * Information about the guest's latest upload.
             */
            'latest_upload' => $latestPhoto ? [
                'id' => $latestPhoto->id,
                'challenge' => $latestPhoto->challenge_key,
                'type' => $latestPhoto->type,

                'ai_status' => $latestPhoto->type === 'video'
                    ? 'completed'
                    : ($latestAnalysis?->status ?? 'pending'),

                'challenge_met' => $latestPhoto->type === 'video'
                    ? true
                    : $latestAnalysis?->challenge_met,

                'challenge_reason' => $latestAnalysis?->challenge_reason,

                'error' => $latestAnalysis?->error,
            ] : null,

            /*
             * Leaderboard.
             */
            'leaders' => $leaders->map(fn ($leader) => [
                'guest_name' => $leader->guest_name,

                'agent_code' => strtoupper(
                    substr(
                        (string) $leader->guest_token,
                        0,
                        4
                    )
                ),

                'is_current' => hash_equals(
                    (string) $leader->guest_token,
                    $token
                ),

                'score' => (int) $leader->score,
            ]),
        ]);
    }

    /**
     * Generate the URL used by the guest gallery.
     *
     * The URL is temporary and cryptographically signed.
     */
    private function photoUrl(Photo $photo): string
    {
        return URL::temporarySignedRoute(
            'mission.photo',
            now()->addHours(2),
            [
                'photo' => $photo->id,
            ]
        );
    }

    /**
     * Serve a gallery photo/video through Laravel.
     *
     * This prevents the browser from directly requesting:
     *
     * /storage/savedimages/...
     *
     * which is what was triggering the ngrok browser warning.
     */
    public function photo(Request $request, Photo $photo): BinaryFileResponse
    {
        /*
         * Make sure the photo actually belongs to this wedding.
         */
        abort_unless(
            $photo->wedding_slug === 'default',
            404
        );

        /*
         * Make sure there is a stored file.
         */
        abort_unless(
            filled($photo->disk_path),
            404
        );

        /*
         * Resolve the physical file path on the public disk.
         */
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        abort_unless(
            $disk->exists($photo->disk_path),
            404
        );

        $path = $disk->path(
            $photo->disk_path
        );

        /*
         * Determine MIME type.
         */
        $mime = $disk->mimeType(
            $photo->disk_path
        ) ?: 'application/octet-stream';

        /*
         * Return the actual file.
         *
         * The browser receives the image/video itself rather than
         * an ngrok warning HTML page.
         */
        return response()->file(
            $path,
            [
                'Content-Type' => $mime,

                'Cache-Control' =>
                    'private, max-age=3600',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }
}