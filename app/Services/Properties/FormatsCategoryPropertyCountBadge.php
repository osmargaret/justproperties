<?php

namespace App\Services\Properties;

class FormatsCategoryPropertyCountBadge
{
    public static function format(int $count, string $suffix = 'Properties'): ?string
    {
        if ($count === 0) {
            return null;
        }

        if ($count <= 9) {
            return "{$count} {$suffix}";
        }

        if ($count === 10) {
            return "10 {$suffix}";
        }

        if ($count < 100) {
            $band = (int) (floor(($count - 1) / 5) * 5);

            return "{$band}+ {$suffix}";
        }

        $band = (int) (floor($count / 100) * 100);

        return "{$band}+ {$suffix}";
    }
}