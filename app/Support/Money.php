<?php

namespace App\Support;

class Money
{
    /**
     * Parse tiền an toàn (EU + US)
     */
    public static function parse($value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = trim((string) $value);

        // Có cả . và ,
        if (str_contains($value, ',') && str_contains($value, '.')) {
            // US: 1,000.50
            if (strpos($value, ',') < strpos($value, '.')) {
                $value = str_replace(',', '', $value);
            }
            // EU: 1.000,50
            else {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            }
        }
        // Chỉ có , → decimal EU
        elseif (str_contains($value, ',')) {
            $value = str_replace(',', '.', $value);
        }

        return (float) $value;
    }

    /**
     * Làm tròn giá bán
     */
    public static function roundUp(float $value, int $step = 1000): int
    {
        if ($value <= 0) return 0;
        return (int) (ceil($value / $step) * $step);
    }

    /**
     * Format hiển thị
     */
    public static function format(int|float $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }
}
