<?php

namespace App\Support;

final class PhoneNormalizer
{
    public static function isPhoneLike(string $value): bool
    {
        $cleaned = preg_replace('/[\s\-()]/', '', trim($value)) ?? '';

        return preg_match('/^(\+?88)?0?1[3-9]\d{8}$/', $cleaned) === 1;
    }

    public static function normalize(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $cleaned = preg_replace('/[\s\-()]/', '', trim($value)) ?? '';

        if (preg_match('/^\+?88(01[3-9]\d{8})$/', $cleaned, $matches)) {
            return '+88'.$matches[1];
        }

        if (preg_match('/^(01[3-9]\d{8})$/', $cleaned, $matches)) {
            return '+88'.$matches[1];
        }

        if (preg_match('/^(1[3-9]\d{8})$/', $cleaned, $matches)) {
            return '+880'.$matches[1];
        }

        return $cleaned;
    }
}
