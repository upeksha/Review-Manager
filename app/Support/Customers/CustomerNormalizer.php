<?php

namespace App\Support\Customers;

use Carbon\Carbon;

class CustomerNormalizer
{
    public static function email(?string $email): ?string
    {
        $email = $email ? strtolower(trim($email)) : null;

        return $email !== '' ? $email : null;
    }

    public static function phone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $normalized = preg_replace('/[^0-9+]/', '', trim($phone));

        return $normalized !== '' ? $normalized : null;
    }

    /**
     * @return array<int, string>
     */
    public static function tags(null|string|array $tags): array
    {
        if (is_array($tags)) {
            return array_values(array_filter(array_map('trim', $tags)));
        }

        if (! $tags) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $tags))));
    }

    public static function date(?string $value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        return Carbon::parse(trim($value));
    }
}
