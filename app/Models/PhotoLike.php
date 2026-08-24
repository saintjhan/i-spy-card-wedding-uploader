<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotoLike extends Model
{
    protected $fillable = ['photo_id', 'guest_token', 'guest_name'];

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }
}
