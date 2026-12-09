<?php

namespace App\Services\Visitors;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class VisitorIdentity
{
    public const COOKIE_NAME = 'visitor_id';

    public function forCurrentVisitor(): string
    {
        $userId = Auth::id();

        if ($userId !== null) {
            return 'user:'.$userId;
        }

        return $this->guestVisitorKey() ?? $this->createGuestVisitorKey();
    }

    public function guestVisitorKey(): ?string
    {
        $token = request()->cookie(self::COOKIE_NAME);

        if (! is_string($token) || strlen($token) !== 64 || ! ctype_xdigit($token)) {
            return null;
        }

        return hash('sha256', $token);
    }

    private function createGuestVisitorKey(): string
    {
        $token = bin2hex(random_bytes(32));

        Cookie::queue(cookie(
            self::COOKIE_NAME,
            $token,
            60 * 24 * 365,
            '/',
            null,
            request()->isSecure(),
            true,
            false,
            'lax',
        ));

        return hash('sha256', $token);
    }
}
