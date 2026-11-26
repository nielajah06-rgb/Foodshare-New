<?php

namespace App\Services;

use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeService
{
    /**
     * Generate a crisp inline SVG QR code without relying on any external API.
     */
    public function svg(string $payload, int $size = 180): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(
                $size,
                1,
                null,
                null,
                Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(26, 26, 26))
            ),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svg = $writer->writeString($payload);

        // Strip XML declaration so it embeds cleanly in HTML/Blade
        return preg_replace('/<\?xml.*?\?>\s*/', '', $svg) ?? $svg;
    }
}
