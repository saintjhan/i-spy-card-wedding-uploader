<?php

use App\Http\Controllers\AdminAlbumController;
use App\Http\Controllers\GuestAlbumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\PhotoAiCallbackController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PhotoLikeController;
use App\Http\Controllers\PhotoUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/mission/status', [MissionController::class, 'status'])
    ->name('mission.status');

/*
|--------------------------------------------------------------------------
| Mission photo delivery
|--------------------------------------------------------------------------
|
| This route serves gallery photos through Laravel instead of exposing
| /storage/... directly to the browser.
|
| The signed middleware prevents somebody from simply changing the
| photo ID and requesting another guest's photo.
|
*/

Route::get('/mission/photo/{photo}', [MissionController::class, 'photo'])
    ->middleware('signed:relative')
    ->name('mission.photo');

Route::get('/admin', [AdminAlbumController::class, 'index'])
    ->name('admin.album');

Route::get('/guests-album', [GuestAlbumController::class, 'index'])
    ->name('guests.album');

Route::post('/photo/{photo}/like', [PhotoLikeController::class, 'toggle'])->name('photo.like');
Route::get('/photo/{photo}/like', [PhotoLikeController::class, 'status'])->name('photo.like.status');

Route::get('/admin/themes', [AdminAlbumController::class, 'themes'])
    ->name('admin.themes');

Route::post('/admin', [AdminAlbumController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/logout', [AdminAlbumController::class, 'logout'])
    ->name('admin.logout');

Route::delete('/admin/photo/{photo}', [AdminAlbumController::class, 'destroyPhoto'])
    ->name('admin.photo.destroy');

Route::post('/admin/theme', [AdminAlbumController::class, 'updateTheme'])
    ->name('admin.theme.update');

/*
|--------------------------------------------------------------------------
| Photo / AJAX endpoints
|--------------------------------------------------------------------------
*/

Route::post('/upload', [PhotoUploadController::class, 'store'])
    ->name('photos.store');

Route::get('/photos', [PhotoController::class, 'index'])
    ->name('photos.index');

/*
|--------------------------------------------------------------------------
| AI callback
|--------------------------------------------------------------------------
*/

Route::post('/ai/photo-analysis-callback', [PhotoAiCallbackController::class, 'store']);
