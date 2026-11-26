<?php

namespace App\Services;

class MapsUrlParser
{
    /**
     * Extract [latitude, longitude] from common Google Maps URLs, embed URLs, or iframe snippets.
     * Returns null if no valid coordinates can be parsed.
     *
     * @return array{0: float, 1: float}|null
     */
    public static function extractCoordinates(?string $input): ?array
    {
        if (!$input) {
            return null;
        }

        // Pattern 1: @lat,lng (standard Google Maps share URLs)
        if (preg_match('/@(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/', $input, $m)) {
            return self::validate((float) $m[1], (float) $m[2]);
        }

        // Pattern 2: !3dLAT!4dLNG (Google Maps embed pb= URLs)
        if (preg_match('/!3d(-?\d{1,3}\.\d+)!4d(-?\d{1,3}\.\d+)/', $input, $m)) {
            return self::validate((float) $m[1], (float) $m[2]);
        }

        // Pattern 3: !2dLNG!3dLAT (alternate embed pb= order)
        if (preg_match('/!2d(-?\d{1,3}\.\d+)!3d(-?\d{1,3}\.\d+)/', $input, $m)) {
            return self::validate((float) $m[2], (float) $m[1]);
        }

        // Pattern 4: ?q=lat,lng or ll=lat,lng or destination=lat,lng
        if (preg_match('/(?:q|ll|destination)=(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/', $input, $m)) {
            return self::validate((float) $m[1], (float) $m[2]);
        }

        return null;
    }

    /**
     * Extract clean iframe src URL if user pasted full <iframe src="..."> HTML.
     */
    public static function cleanUrl(?string $input): ?string
    {
        if (!$input) {
            return null;
        }
        $trimmed = trim($input);
        if (preg_match('/src=["\']([^"\']+)["\']/i', $trimmed, $m)) {
            return $m[1];
        }

        return $trimmed;
    }

    /**
     * @return array{0: float, 1: float}|null
     */
    private static function validate(float $lat, float $lng): ?array
    {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return null;
        }

        return [round($lat, 7), round($lng, 7)];
    }
}
