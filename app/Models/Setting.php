<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'type', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'text'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );
    }

    /**
     * Build a safe hex/RGB palette from a hex accent color setting.
     *
     * @return array{500: string, 400: string, 300: string, 200: string, 950: string, rgb: string}
     */
    public static function accentPalette(?string $hex = null): array
    {
        $hex = $hex ?? static::get('accent_color', '#10b981');
        if (! is_string($hex) || ! preg_match('/^#[0-9a-fA-F]{6}$/', trim($hex))) {
            $hex = '#10b981';
        } else {
            $hex = strtolower(trim($hex));
        }

        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');

        $mix = static function (int $r1, int $g1, int $b1, int $r2, int $g2, int $b2, float $weight): string {
            $rOut = (int) round($r1 * (1 - $weight) + $r2 * $weight);
            $gOut = (int) round($g1 * (1 - $weight) + $g2 * $weight);
            $bOut = (int) round($b1 * (1 - $weight) + $b2 * $weight);

            return sprintf('#%02x%02x%02x', $rOut, $gOut, $bOut);
        };

        return [
            '500' => $hex,
            '400' => $mix($r, $g, $b, 255, 255, 255, 0.20),
            '300' => $mix($r, $g, $b, 255, 255, 255, 0.38),
            '200' => $mix($r, $g, $b, 255, 255, 255, 0.58),
            '950' => $mix($r, $g, $b, 9, 9, 11, 0.82),
            'rgb' => "{$r}, {$g}, {$b}",
        ];
    }
}
