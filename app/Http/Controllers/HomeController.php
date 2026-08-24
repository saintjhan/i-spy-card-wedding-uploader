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
        $latestPhoto = Photo::query()->where('wedding_slug', 'default')->whereNotNull('disk_path')->where('converted', true)->latest()->first();
        $guestPhotoCount = Photo::query()->where('wedding_slug', 'default')->whereNotNull('disk_path')->where('converted', true)->count();

        return view('home', [
            'wedding' => $wedding,
            'latestPhoto' => $latestPhoto ? [
                'url' => URL::temporarySignedRoute('mission.photo', now()->addHours(2), ['photo' => $latestPhoto->id], false),
                'type' => $latestPhoto->type,
            ] : null,
            'guestPhotoCount' => $guestPhotoCount,
        ]);
    }
}
