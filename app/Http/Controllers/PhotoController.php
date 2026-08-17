<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /**
     * Returns the current gallery as JSON, polled by the front-end every
     * second (same contract as the original load_images.php).
     */
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->session()->get('album_admin.default', false), 403);

        $photos = Photo::query()
            ->where('wedding_slug', 'default')
            ->whereNotNull('disk_path')
            ->where('converted', true)
            ->when($request->integer('after_id') > 0, fn($query) => $query->where('id', '>', $request->integer('after_id')))
            ->orderByDesc('created_at')
            ->get();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        $output = $photos->map(function (Photo $photo) use ($disk) {
            return [
                'id' => $photo->id,
                'file' => basename($photo->disk_path),
                'url' => $disk->url($photo->disk_path),
                'type' => $photo->type,
                'icon' => $photo->icon,
                'timestamp' => $photo->created_at->timestamp,
                'userName' => $photo->guest_name,
                'fileExtension' => pathinfo($photo->disk_path, PATHINFO_EXTENSION),
            ];
        });

        return response()->json($output);
    }
}