<?php

namespace App\Services;

class MeasurementService
{
    public const MM_PER_INCH = 25.4;
    public const ROUND_INCREMENT_INCHES = 6;
    public const SQ_INCHES_PER_SQ_FT = 144;

    /**
     * Convert millimetres to inches.
     */
    public static function mmToInches(float $mm): float
    {
        if ($mm <= 0) {
            return 0.0;
        }

        return $mm / self::MM_PER_INCH;
    }

    /**
     * Independently round UP a millimetre dimension to the next multiple of 6 inches.
     * Uses 9-decimal rounding before ceil() to prevent IEEE-754 noise on exact multiples
     * (e.g. 152.4 mm = 6 in, 1524 mm = 60 in).
     */
    public static function roundUpToSixInches(float $mm): int
    {
        if ($mm <= 0) {
            return 0;
        }

        $inches = self::mmToInches($mm);
        $multiples = round($inches / self::ROUND_INCREMENT_INCHES, 9);

        return (int) (ceil($multiples) * self::ROUND_INCREMENT_INCHES);
    }

    /**
     * Calculate 6-inch rounded dimensions and final square feet from MM inputs.
     *
     * @return array{
     *     width_mm: float,
     *     height_mm: float,
     *     width_inches: float,
     *     height_inches: float,
     *     rounded_width: int,
     *     rounded_height: int,
     *     total_sq_inches: int,
     *     final_sqft: float
     * }
     */
    public static function calculate(float $widthMm, float $heightMm): array
    {
        $widthInches = self::mmToInches($widthMm);
        $heightInches = self::mmToInches($heightMm);

        $roundedWidth = self::roundUpToSixInches($widthMm);
        $roundedHeight = self::roundUpToSixInches($heightMm);

        $totalSqInches = $roundedWidth * $roundedHeight;
        $finalSqFt = $totalSqInches > 0
            ? round($totalSqInches / self::SQ_INCHES_PER_SQ_FT, 2)
            : 0.0;

        return [
            'width_mm' => round($widthMm, 2),
            'height_mm' => round($heightMm, 2),
            'width_inches' => round($widthInches, 2),
            'height_inches' => round($heightInches, 2),
            'rounded_width' => $roundedWidth,
            'rounded_height' => $roundedHeight,
            'total_sq_inches' => $totalSqInches,
            'final_sqft' => $finalSqFt,
        ];
    }
}
