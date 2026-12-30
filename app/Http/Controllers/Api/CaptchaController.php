<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CaptchaController extends Controller
{
    private const ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    private const CODE_LENGTH = 5;
    private const TTL_MINUTES = 5;

    public function generate()
    {
        $code = $this->generateCode(self::CODE_LENGTH);
        $captchaId = (string) Str::uuid();

        Cache::put("captcha:{$captchaId}", $code, now()->addMinutes(self::TTL_MINUTES));

        $svg = $this->renderSvg($code);
        $image = 'data:image/svg+xml;base64,' . base64_encode($svg);

        return response()
            ->json([
                'captcha_id' => $captchaId,
                'image' => $image,
            ], 200)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function generateCode(int $length): string
    {
        $max = strlen(self::ALPHABET) - 1;
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        return $code;
    }

    private function renderSvg(string $code): string
    {
        $width = 180;
        $height = 56;
        $colors = ['#1e293b', '#0f4c81', '#1e3a5f', '#334155', '#0f5132'];
        $lineColors = ['#cbd5e1', '#94a3b8', '#bae6fd', '#e2e8f0'];

        $elements = [];

        // Background
        $elements[] = sprintf(
            '<rect width="%d" height="%d" rx="6" fill="#f8fafc"/>',
            $width,
            $height
        );

        // Subtle noise lines
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $stroke = $lineColors[random_int(0, count($lineColors) - 1)];
            $strokeWidth = random_int(10, 18) / 10;

            $elements[] = sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="%.1f" opacity="0.8"/>',
                $x1,
                $y1,
                $x2,
                $y2,
                $stroke,
                $strokeWidth
            );
        }

        // Subtle noise dots
        for ($i = 0; $i < 24; $i++) {
            $cx = random_int(6, $width - 6);
            $cy = random_int(6, $height - 6);
            $r = random_int(8, 16) / 10;
            $fill = $lineColors[random_int(0, count($lineColors) - 1)];

            $elements[] = sprintf(
                '<circle cx="%d" cy="%d" r="%.1f" fill="%s" opacity="0.85"/>',
                $cx,
                $cy,
                $r,
                $fill
            );
        }

        // Characters
        $length = strlen($code);
        $slotWidth = ($width - 28) / $length;

        for ($i = 0; $i < $length; $i++) {
            $char = htmlspecialchars($code[$i], ENT_XML1, 'UTF-8');
            $x = 14 + ($i * $slotWidth) + ($slotWidth / 2) + random_int(-3, 3);
            $y = ($height / 2) + 9 + random_int(-4, 4);
            $rotate = random_int(-14, 14);
            $fontSize = random_int(24, 28);
            $color = $colors[random_int(0, count($colors) - 1)];

            $elements[] = sprintf(
                '<text x="%.1f" y="%.1f" font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace" font-size="%d" font-weight="700" fill="%s" text-anchor="middle" transform="rotate(%d %.1f %.1f)">%s</text>',
                $x,
                $y,
                $fontSize,
                $color,
                $rotate,
                $x,
                $y,
                $char
            );
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">%s</svg>',
            $width,
            $height,
            $width,
            $height,
            implode('', $elements)
        );
    }
}
