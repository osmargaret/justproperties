<?php

namespace App\Support\Validation;

use Illuminate\Validation\Rule;

class CategoryExistsRules
{
    /**
     * Exists rule for category id; uses 0/1 for is_property so SQLite in tests matches MySQL.
     *
     * @return list<\Illuminate\Contracts\Validation\ValidationRule|string>
     */
    public static function idForPropertyType(bool $isProperty): array
    {
        return [
            'integer',
            Rule::exists('categories', 'id')->where('is_property', $isProperty ? 1 : 0),
        ];
    }
}