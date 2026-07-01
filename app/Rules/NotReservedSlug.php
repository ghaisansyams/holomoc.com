<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NotReservedSlug implements ValidationRule
{
    public const RESERVED_SLUGS = [
        'games',
        'articles',
        'inquiry',
        'digital-products',
        'equipments',
        'login',
        'register',
        'verify',
        'forgot-password',
        'reset-password',
        'profile',
        'logout',
        'google',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (in_array(Str::slug($value), self::RESERVED_SLUGS, true)) {
            $fail('This name is reserved and cannot be used. Please choose a different name.');
        }
    }
}
