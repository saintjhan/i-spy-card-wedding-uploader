<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeddingSetting extends Model
{
    protected $fillable = [
        'wedding_slug',
        'theme_name',
        'theme_primary',
        'theme_accent',
        'theme_background',
    ];

    public static function current(string $weddingSlug = 'default'): self
    {
        return static::query()->firstOrCreate(
            ['wedding_slug' => $weddingSlug],
            [
                'theme_name' => 'Sage & Sky (default)',
                'theme_primary' => '#6f7b48',
                'theme_accent' => '#87b9e9',
                'theme_background' => '#faf8f5',
            ]
        );
    }

    public function toThemeArray(): array
    {
        return [
            'name' => $this->theme_name,
            'primary' => $this->theme_primary,
            'accent' => $this->theme_accent,
            'background' => $this->theme_background,
        ];
    }
}