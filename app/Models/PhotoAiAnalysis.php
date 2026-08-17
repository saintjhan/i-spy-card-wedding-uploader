<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotoAiAnalysis extends Model
{
    protected $fillable = [
        'photo_id',
        'quality_score',
        'is_blurry',
        'is_too_dark',
        'is_overexposed',
        'is_screenshot',
        'is_wedding_relevant',
        'challenge_met',
        'challenge_reason',
        'safety_status',
        'confidence',
        'reason',
        'status',
        'processed_at',
        'error',
    ];

    protected function casts(): array
    {
        return [
            'quality_score' => 'integer',
            'is_blurry' => 'boolean',
            'is_too_dark' => 'boolean',
            'is_overexposed' => 'boolean',
            'is_screenshot' => 'boolean',
            'is_wedding_relevant' => 'boolean',
            'challenge_met' => 'boolean',
            'confidence' => 'float',
            'processed_at' => 'datetime',
        ];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }
}