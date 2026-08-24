<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PhotoLikeController extends Controller
{
    public function toggle(Request $request, Photo $photo): JsonResponse
    {
        $data = $request->validate(['guest_token' => ['required', 'string', 'size:64'], 'guest_name' => ['required', 'string', 'max:120']]);
        $like = PhotoLike::where('photo_id', $photo->id)->where('guest_token', $data['guest_token'])->first();
        $like ? $like->delete() : PhotoLike::create(['photo_id' => $photo->id, ...$data]);

        $photo->load('likes');

        return response()->json([
            'liked' => ! $like,
            'like_count' => $photo->likes->count(),
            'liked_by' => $photo->likes->pluck('guest_name')->values(),
        ]);
    }

    public function status(Request $request, Photo $photo): JsonResponse
    {
        $token = $request->string('guest_token')->toString();
        $photo->load('likes');

        return response()->json([
            'liked' => $token !== '' && $photo->likes->contains('guest_token', $token),
            'like_count' => $photo->likes->count(),
            'liked_by' => $photo->likes->pluck('guest_name')->values(),
        ]);
    }
}
