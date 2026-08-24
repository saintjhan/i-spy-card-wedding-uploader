<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\WeddingSetting;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AdminAlbumController extends Controller
{
    private const THEME_PRESETS = [
        'Sage & Sky' => ['primary' => '#6f7b48', 'accent' => '#87b9e9', 'background' => '#faf8f5'],
        'Blush & Gold' => ['primary' => '#b98b5e', 'accent' => '#e7b4b4', 'background' => '#fdf6f0'],
        'Dusty Blue' => ['primary' => '#4a6a8a', 'accent' => '#a7c4d9', 'background' => '#f5f8fa'],
        'Terracotta' => ['primary' => '#a4552f', 'accent' => '#d8be6d', 'background' => '#fbf3ea'],
        'Navy & Gold' => ['primary' => '#1f2a44', 'accent' => '#c9a24b', 'background' => '#f7f6f2'],
        'Black & White' => ['primary' => '#1a1a1a', 'accent' => '#8a8a8a', 'background' => '#ffffff'],
        'Champagne & Ivory' => ['primary' => '#8a6a45', 'accent' => '#d6b56d', 'background' => '#fffaf0'],
        'Lavender & Pearl' => ['primary' => '#665477', 'accent' => '#c9b6d8', 'background' => '#fbf8fc'],
        'Rosewood & Cream' => ['primary' => '#7d3f4a', 'accent' => '#d8a0a0', 'background' => '#fff8f5'],
        'Olive & Linen' => ['primary' => '#596044', 'accent' => '#c5ad7a', 'background' => '#f8f5ec'],
        'Coastal Blue' => ['primary' => '#3f6673', 'accent' => '#9bc6ca', 'background' => '#f2f9f8'],
        'Plum & Blush' => ['primary' => '#653b58', 'accent' => '#d9a9b8', 'background' => '#fcf5f8'],
    ];

    public function index(Request $request): View
    {
        $weddingData = config('wedding');

        $authorized = (bool) $request->session()->get('album_admin.default', false);

        $folders = collect();
        $totalPhotos = 0;
        $currentTheme = WeddingSetting::current()->toThemeArray();

        if ($authorized) {
            // Mission key => label, so folders can show the human-readable
            // challenge title instead of the raw challenge_key slug.
            $missionLabels = collect($weddingData['scavenger_hunt']['items'] ?? [])
                ->pluck('label', 'key');

            $photos = Photo::query()
                ->where('wedding_slug', 'default')
                ->whereNotNull('disk_path')
                ->where('converted', true)
                ->with(['aiAnalysis', 'likes'])
                ->latest()
                ->get();

            $totalPhotos = $photos->count();

            $allFolders = $this->buildFolders($photos, $missionLabels);
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 10;

            $folders = new LengthAwarePaginator(
                $allFolders->forPage($currentPage, $perPage)->values(),
                $allFolders->count(),
                $perPage,
                $currentPage,
                ['path' => LengthAwarePaginator::resolveCurrentPath()],
            );
        }

        $themePresets = self::THEME_PRESETS;

        return view('admin-album', compact('authorized', 'folders', 'totalPhotos', 'weddingData', 'currentTheme', 'themePresets'));
    }

    public function themes(Request $request): View
    {
        $authorized = (bool) $request->session()->get('album_admin.default', false);
        abort_unless($authorized, 403);

        $currentTheme = WeddingSetting::current()->toThemeArray();

        return view('admin-themes', [
            'authorized' => $authorized,
            'currentTheme' => $currentTheme,
            'themePresets' => self::THEME_PRESETS,
        ]);
    }

    public function updateTheme(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->session()->get('album_admin.default', false), 403);

        $hex = ['regex:/^#[0-9a-fA-F]{6}$/'];

        $validated = $request->validate([
            'theme_name' => ['nullable', 'string', 'max:60'],
            'theme_primary' => ['required', 'string', ...$hex],
            'theme_accent' => ['required', 'string', ...$hex],
            'theme_background' => ['required', 'string', ...$hex],
        ]);

        $setting = WeddingSetting::current();
        $setting->update([
            'theme_name' => $validated['theme_name'] ?: null,
            'theme_primary' => $validated['theme_primary'],
            'theme_accent' => $validated['theme_accent'],
            'theme_background' => $validated['theme_background'],
        ]);

        return back()->with('theme_saved', true);
    }

    /**
     * Group photos into one "folder" per guest (agent), not per challenge.
     * Each folder contains only that guest's own uploads. The folder's
     * thumbnail and displayed label (latest challenge name + guest name)
     * come from that guest's single most recent upload.
     *
     * Guests without a guest_token (legacy uploads made before the
     * token system existed) are grouped by name instead, so they still
     * get separated into their own folders rather than merged together.
     */
    private function buildFolders(Collection $photos, Collection $missionLabels): Collection
    {
        return $photos
            ->map(function (Photo $photo) use ($missionLabels) {
                $isBlocked = $photo->aiAnalysis?->safety_status === 'unsafe';
                $countsTowardMission = $this->countsTowardChallenge($photo)
                    && $photo->challenge_key
                    && $missionLabels->has($photo->challenge_key);

                return [
                    'id' => $photo->id,
                    'folder_key' => $isBlocked
                        ? 'blocked'
                        : ($photo->guest_token ?: 'legacy-'.$photo->guest_name),
                    'challenge_label' => $isBlocked
                        ? 'Blocked'
                        : ($countsTowardMission
                            ? $missionLabels->get($photo->challenge_key)
                            : 'Others'),
                    'url' => URL::temporarySignedRoute(
                        'mission.photo',
                        now()->addHours(2),
                        ['photo' => $photo->id],
                        false,
                    ),
                    'type' => $photo->type,
                    'name' => $photo->guest_name,
                    'agent_code' => $photo->guest_token ? strtoupper(substr($photo->guest_token, 0, 4)) : 'LEGACY',
                    'challenge' => $photo->challenge_key,
                    'caption' => $photo->caption,
                    // ISO 8601 — formatted client-side into the "Aug 4, 6:00 PM"
                    // story-header style so it stays in the guest's local time.
                    'created_at' => $photo->created_at?->toIso8601String(),
                    'like_count' => $photo->likes->count(),
                    'liked_by' => $photo->likes->pluck('guest_name')->values(),
                ];
            })
            // $photos is already ordered latest-first, so the FIRST photo
            // groupBy() sees for a given guest is that guest's most recent
            // upload — used as the folder's thumbnail and label. This also
            // means folders naturally end up ordered by whichever guest was
            // most recently active, with no extra sorting needed.
            ->groupBy('folder_key')
            ->map(fn (Collection $items, string $key) => [
                'key' => $key,
                'label' => $items->first()['challenge_label'].' — '.$items->first()['name'],
                'thumbnail' => $items->first(),
                'count' => $items->count(),
                'photos' => $items->values(),
            ])
            ->values();
    }

    /**
     * Mirrors the exact validity rule already used in MissionController
     * and PhotoUploadController to decide whether a photo counts toward
     * a guest's score. Kept identical on purpose — "valid" should mean
     * the same thing everywhere in the app.
     */
    private function countsTowardChallenge(Photo $photo): bool
    {
        if ($photo->type === 'video') {
            return true;
        }

        $ai = $photo->aiAnalysis;

        // Only challenge_met and safety_status gate validity — quality
        // signals (blur, darkness, exposure, screenshot, relevance) are
        // still recorded on the analysis row but no longer block a guest's
        // score, per PhotoUploadController.
        return $ai
            && $ai->status === 'completed'
            && $ai->safety_status === 'safe'
            && $ai->challenge_met;
    }

    /**
     * Delete a single guest capture from the admin story viewer.
     *
     * Mirrors the same "album_admin.default" session gate used by index()/
     * login()/logout() rather than introducing a new auth mechanism, and
     * removes both the DB row and the underlying file(s) on disk.
     * photo_ai_analyses cascades on delete (see its migration's
     * ->cascadeOnDelete()), so no separate cleanup is needed there.
     */
    public function destroyPhoto(Request $request, Photo $photo): JsonResponse
    {
        abort_unless($photo->wedding_slug === 'default', 404);
        abort_unless((bool) $request->session()->get('album_admin.default', false), 403);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if ($photo->disk_path && $disk->exists($photo->disk_path)) {
            $disk->delete($photo->disk_path);
        }

        // Videos may still have their pre-compression original sitting in
        // original_videos/ (not yet converted) or original_backups/
        // (already converted) — clean up either one if present.
        if ($photo->original_video_path && $disk->exists($photo->original_video_path)) {
            $disk->delete($photo->original_video_path);
        }

        $photo->delete();

        return response()->json(['status' => 'success']);
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);
        $expected = config('wedding.admin_password');

        if (! is_string($expected) || ! hash_equals($expected, $request->string('password')->toString())) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        $request->session()->put('album_admin.default', true);
        $request->session()->regenerate();

        return back();
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('album_admin.default');

        return back();
    }
}
