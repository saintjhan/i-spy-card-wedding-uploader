<?php

namespace App\Http\Controllers;

use App\Models\PhotoAiAnalysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoAiCallbackController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $expectedSecret = config('ai.n8n_secret');
        $providedSecret = $request->header('X-AI-Webhook-Secret');

        if (! $expectedSecret || ! $providedSecret || ! hash_equals($expectedSecret, $providedSecret)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or missing webhook secret.',
            ], 401);
        }

        $request->validate([
            'photo_id' => ['required', 'integer', 'exists:photos,id'],

            'analysis' => ['required', 'array'],
            'analysis.quality_score' => ['required', 'numeric', 'between:0,100'],
            'analysis.is_blurry' => ['required', 'boolean'],
            'analysis.is_too_dark' => ['required', 'boolean'],
            'analysis.is_overexposed' => ['required', 'boolean'],
            'analysis.is_screenshot' => ['required', 'boolean'],
            'analysis.is_wedding_relevant' => ['required', 'boolean'],

            // NEW: AI must decide whether this photo actually satisfies the mission.
            'analysis.challenge_met' => ['required', 'boolean'],
            'analysis.challenge_reason' => ['nullable', 'string'],

            'analysis.safety_status' => ['required', 'in:safe,questionable,unsafe'],
            'analysis.confidence' => ['required', 'numeric', 'between:0,1'],
            'analysis.reason' => ['nullable', 'string'],
        ]);

        $analysis = PhotoAiAnalysis::query()
            ->where('photo_id', $request->integer('photo_id'))
            ->firstOrFail();

        $ai = $request->input('analysis');

        $analysis->update([
            'quality_score' => $ai['quality_score'],
            'is_blurry' => $ai['is_blurry'],
            'is_too_dark' => $ai['is_too_dark'],
            'is_overexposed' => $ai['is_overexposed'],
            'is_screenshot' => $ai['is_screenshot'],
            'is_wedding_relevant' => $ai['is_wedding_relevant'],

            // NEW
            'challenge_met' => $ai['challenge_met'],
            'challenge_reason' => $ai['challenge_reason'] ?? null,

            'safety_status' => $ai['safety_status'],
            'confidence' => $ai['confidence'],
            'reason' => $ai['reason'] ?? null,
            'status' => 'completed',
            'processed_at' => now(),
            'error' => null,
        ]);

        if ($analysis->photo->isVideo()) {
            Storage::disk('public')->deleteDirectory('savedimages/frames/'.$analysis->photo_id);
        }

        return response()->json([
            'status' => 'success',
            'photo_id' => $analysis->photo_id,
            'safety_status' => $analysis->safety_status,
        ]);
    }
}
