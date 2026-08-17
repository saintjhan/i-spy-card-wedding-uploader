<?php

namespace App\Services;

class GuestIconResolver
{
    /**
     * Resolve the Font Awesome icon class for a given (already-cleaned)
     * guest name, based on the name groups in config/wedding.php.
     */
    public static function resolve(string $guestName): string
    {
        $lower = strtolower($guestName);

        if ($guestName === '' || $lower === 'anonymous') {
            return config('wedding.anonymous_icon');
        }

        if ($lower === 'test') {
            return config('wedding.test_icon');
        }

        foreach (config('wedding.icon_groups', []) as $group) {
            $names = array_map(fn ($n) => strtolower(trim($n)), $group['names']);

            if (in_array($lower, $names, true)) {
                return $group['icon'];
            }
        }

        return config('wedding.default_icon');
    }
}
