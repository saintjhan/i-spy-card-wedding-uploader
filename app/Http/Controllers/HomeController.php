<?php

namespace App\Http\Controllers;

use App\Models\WeddingSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $wedding = config('wedding');
        $wedding['theme'] = WeddingSetting::current()->toThemeArray();

        return view('home', [
            'wedding' => $wedding,
        ]);
    }
}