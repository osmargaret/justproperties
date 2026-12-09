<?php

namespace App\Support\Html;

class SanitizesPostContent
{
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><ul><ol><li><a><h2><h3><h4><blockquote><figure><figcaption><img>';

    public function sanitize(string $html): string
    {
        $clean = strip_tags($html, self::ALLOWED_TAGS);

        return trim($clean);
    }
}