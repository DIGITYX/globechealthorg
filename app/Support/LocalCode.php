<?php

namespace App\Support;

use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * QR codes and barcodes generated on this server.
 *
 * Certificates, marksheets, transcripts and ID cards used to build these as
 * <img src="https://quickchart.io/qr?text=..."> — which put every student's name,
 * enrollment number and course into a third party's access logs, and made every
 * one of those documents depend on that service staying up. Both libraries used
 * here were already required in composer.json and are already used elsewhere in
 * app/Services; this only finishes the move.
 *
 * Code 39 is kept as the barcode default because that is what the replaced URLs
 * asked for, so existing scanners keep reading the same symbology.
 */
final class LocalCode
{
    /** Longest text accepted. Enrollment lines run well under this. */
    public const MAX_TEXT = 300;

    /** QR as a PNG data URI. $size is the requested pixel width, as the old URLs expressed it. */
    public static function qr(string $text, int $size = 0): string
    {
        // chillerlan sizes by module, not by pixel: a QR of this payload is
        // ~33 modules across, so scale 4 lands near 150px and 6 near 220px.
        $scale = $size > 0 ? max(2, min(12, (int) round($size / 33))) : 6;

        return (new QRCode(new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => true,
            'scale' => $scale,
            'quietzoneSize' => 1,
        ])))->render(self::clamp($text));
    }

    /** Barcode as a PNG data URI. */
    public static function barcode(string $value, string $type = 'code39'): string
    {
        $generator = new BarcodeGeneratorPNG();
        $symbology = match (strtolower($type)) {
            'code128' => $generator::TYPE_CODE_128,
            default => $generator::TYPE_CODE_39,
        };
        // Code 39 carries uppercase, digits and a few symbols only; lowercase would
        // otherwise throw and break the whole document.
        $value = self::clamp($value);
        if ($symbology === $generator::TYPE_CODE_39) {
            $value = strtoupper($value);
        }

        return 'data:image/png;base64,' . base64_encode($generator->getBarcode($value, $symbology, 2, 60));
    }

    /** Raw PNG bytes for the QR, for the image route. */
    public static function qrPng(string $text, int $size = 0): string
    {
        return (string) base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', self::qr($text, $size)), true);
    }

    /** Raw PNG bytes for the barcode, for the image route. */
    public static function barcodePng(string $value, string $type = 'code39'): string
    {
        return (string) base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', self::barcode($value, $type)), true);
    }

    private static function clamp(string $text): string
    {
        $text = trim($text);

        return $text === '' ? '-' : mb_substr($text, 0, self::MAX_TEXT);
    }
}
