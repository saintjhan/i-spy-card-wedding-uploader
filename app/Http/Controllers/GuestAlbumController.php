<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\WeddingSetting;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class GuestAlbumController extends Controller
{
    public function index(): View
    {
        $weddingData = config('wedding');
        $missionLabels = collect($weddingData['scavenger_hunt']['items'] ?? [])->pluck('label', 'key');
        $photos = Photo::query()
            ->where('wedding_slug', 'default')
            ->whereNotNull('disk_path')
            ->where('converted', true)
            ->whereHas('aiAnalysis', function ($ai): void {
                $ai->where('challenge_met', true)->where('safety_status', 'safe');
            })
            ->with(['aiAnalysis', 'likes'])
            ->latest()
            ->get();

        $allFolders = $this->buildFolders($photos, $missionLabels);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 12;
        $folders = new LengthAwarePaginator(
            $allFolders->forPage($currentPage, $perPage)->values(),
            $allFolders->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()],
        );

        return view('guests-album', [
            'folders' => $folders,
            'totalPhotos' => $photos->count(),
            'weddingData' => $weddingData,
            'currentTheme' => WeddingSetting::current()->toThemeArray(),
        ]);
    }

    private function buildFolders(Collection $photos, Collection $missionLabels): Collection
    {
        return $photos->map(function (Photo $photo) use ($missionLabels): array {
            $countsTowardMission = $photo->challenge_key && $missionLabels->has($photo->challenge_key);

            return [
                'id' => $photo->id,
                'folder_key' => $photo->guest_token ?: 'legacy-'.$photo->guest_name,
                'challenge_label' => $countsTowardMission ? $missionLabels->get($photo->challenge_key) : 'Others',
                'url' => URL::temporarySignedRoute('mission.photo', now()->addHours(2), ['photo' => $photo->id], false),
                'type' => $photo->type,
                'name' => $photo->guest_name,
                'agent_code' => $photo->guest_token ? strtoupper(substr($photo->guest_token, 0, 4)) : 'LEGACY',
                'challenge' => $photo->challenge_key,
                'caption' => $photo->caption,
                'created_at' => $photo->created_at?->toIso8601String(),
                'like_count' => $photo->likes->count(),
                'liked_by' => $photo->likes->pluck('guest_name')->values(),
            ];
        })->map(fn (array $photo): array => [
            'key' => 'photo-'.$photo['id'],
            'label' => $photo['challenge_label'].' — '.$photo['name'],
            'thumbnail' => $photo,
            'count' => 1,
            'photos' => collect([$photo]),
        ])->values();
    }
}
