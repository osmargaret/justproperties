<?php

namespace App\Support\Auth;

class LoginRedirect
{
    /** @var array<string, string> */
    private const ALLOWED_ROUTE_NAMES = [
        'list-property' => 'list-property',
    ];

    public static function resolveDestination(?string $redirectKey, string $defaultUrl): string
    {
        if ($redirectKey === null || $redirectKey === '') {
            return $defaultUrl;
        }

        if (! isset(self::ALLOWED_ROUTE_NAMES[$redirectKey])) {
            return $defaultUrl;
        }

        return route(self::ALLOWED_ROUTE_NAMES[$redirectKey]);
    }

    public static function listPropertyLoginUrl(): string
    {
        return route('login', ['redirect' => 'list-property']);
    }
}