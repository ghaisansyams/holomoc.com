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
        'clients',
        'art',
        'admin',
        'article',
        'game',
        'equipment',
        'digital-product',
        'history',
        'cms-preview',
        'game-checkout',
        'game-rent',
        'digital-product-checkout',
        'storage',
        'lang',
        'all-products',
        'about-us',
        'portfolio',
        'chat',
        'vendor',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (in_array(Str::slug($value), self::RESERVED_SLUGS, true)) {
            $fail('This name is reserved and cannot be used. Please choose a different name.');
        }
    }
}
