<?php

namespace App\Support\Validation;

use Illuminate\Support\Facades\App;

class ValidatesSubscriptionEmail
{
    /**
     * RFC validation always; DNS check in non-testing environments (offline CI cannot resolve reliably).
     *
     * @return list<string>
     */
    public static function rules(int $maxLength = 255): array
    {
        $format = App::environment('testing') ? 'email:rfc' : 'email:rfc,dns';

        return ['required', $format, 'max:'.$maxLength];
    }
}