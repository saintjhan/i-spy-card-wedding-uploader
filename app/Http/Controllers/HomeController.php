<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\WeddingSetting;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $wedding = config('wedding');
        $wedding['theme'] = WeddingSetting::current()->toThemeArray();
        $verifiedPhotos = fn ($query) => $query
            ->where('wedding_slug', 'default')
            ->whereNotNull('disk_path')
            ->where('converted', true)
            ->whereHas('aiAnalysis', function ($analysis): void {
                $analysis->where('safety_status', 'safe')->where('challenge_met', true);
            });
        $latestPhotos = Photo::query()
            ->where($verifiedPhotos)
            ->where('type', 'image')
            ->latest()
            ->limit(2)
            ->get();
        $guestPhotoCount = Photo::query()->where($verifiedPhotos)->count();

        return view('home', [
            'wedding' => $wedding,
            'latestPhotos' => $latestPhotos->map(fn (Photo $photo): array => [
                'url' => URL::temporarySignedRoute('mission.photo', now()->addHours(2), ['photo' => $photo->id], false),
                'type' => $photo->type,
            ]),
            'guestPhotoCount' => $guestPhotoCount,
        ]);
    }
}
