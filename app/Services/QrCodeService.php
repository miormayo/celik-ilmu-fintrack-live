<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public static function generate(string $payload): ?string
    {
        if (!class_exists(QRCode::class)) {
            return null;
        }

        try {
            $optionsData = ['scale' => 5];

            if (extension_loaded('gd') && class_exists(\chillerlan\QRCode\Output\QRGdImagePNG::class)) {
                $optionsData['outputInterface'] = \chillerlan\QRCode\Output\QRGdImagePNG::class;
                $optionsData['outputBase64'] = true;
            } elseif (extension_loaded('gd') && defined(QRCode::class . '::OUTPUT_IMAGE_PNG')) {
                $optionsData['outputType'] = constant(QRCode::class . '::OUTPUT_IMAGE_PNG');
                $optionsData['imageBase64'] = true;
            }

            $rendered = (new QRCode(new QROptions($optionsData)))->render($payload);

            return self::normalizeDataUri($rendered);
        } catch (\Throwable $e) {
            try {
                $fallback = (new QRCode())->render($payload);
                return self::normalizeDataUri($fallback);
            } catch (\Throwable $inner) {
                return null;
            }
        }
    }

    private static function normalizeDataUri(string $output): string
    {
        $trimmed = trim($output);
        if (str_starts_with($trimmed, 'data:image/')) {
            return $trimmed;
        }
        if (str_starts_with($trimmed, '<svg')) {
            return 'data:image/svg+xml;base64,' . base64_encode($trimmed);
        }

        return 'data:image/png;base64,' . base64_encode($output);
    }
}
