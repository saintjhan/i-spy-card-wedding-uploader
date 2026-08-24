<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'wedding_slug',
        'guest_name',
        'guest_token',
        'challenge_key',
        'caption',
        'disk_path',
        'original_video_path',
        'extension',
        'type',
        'icon',
        'converted',
    ];

    protected $casts = [
        'converted' => 'boolean',
    ];

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function aiAnalysis(): HasOne
    {
        return $this->hasOne(PhotoAiAnalysis::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PhotoLike::class);
    }

    /**
     * Public URL of the file currently shown in the gallery
     * (the compressed version once conversion has finished).
     */
    public function url(): string
    {
        return Storage::disk('public')->url($this->disk_path);
    }
}
