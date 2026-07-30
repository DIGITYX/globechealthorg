<?php

namespace App\Support;

/**
 * Helpers for embedding images into Dompdf-rendered PDFs.
 *
 * Dompdf renders images pixel-by-pixel, so a large source image (e.g. a
 * 3660x3392 logo) can add ~10s per image even when displayed at ~100px.
 * dataUri() downscales the image to display size before embedding and caches
 * the scaled result on disk (keyed by path + mtime + size).
 */
class PdfImage
{
    /**
     * Return a base64 data: URI for an image, downscaled so its longest side is
     * at most $maxDim px. Returns null if the file is missing/unreadable.
     */
    public static function dataUri(?string $absolutePath, int $maxDim = 500): ?string
    {
        if (!$absolutePath || !is_file($absolutePath)) {
            return null;
        }

        $info = @getimagesize($absolutePath);
        if ($info === false) {
            return null;
        }

        [$width, $height] = $info;
        $mime = $info['mime'] ?? 'image/png';

        // Already small enough, or GD unavailable — embed as-is.
        if (($width <= $maxDim && $height <= $maxDim) || !function_exists('imagecreatetruecolor')) {
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($absolutePath));
        }

        $cacheDir = storage_path('app/pdf-image-cache');
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }
        $cacheFile = $cacheDir . '/' . md5($absolutePath . '|' . filemtime($absolutePath) . '|' . $maxDim) . '.png';
        if (is_file($cacheFile)) {
            return 'data:image/png;base64,' . base64_encode(file_get_contents($cacheFile));
        }

        $src = self::loadSource($absolutePath, $info[2]);
        if (!$src) {
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($absolutePath));
        }

        $scale     = $maxDim / max($width, $height);
        $newWidth  = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $dst = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagepng($dst, $cacheFile, 6);
        imagedestroy($src);
        imagedestroy($dst);

        return is_file($cacheFile)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($cacheFile))
            : 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($absolutePath));
    }

    private static function loadSource(string $path, int $type)
    {
        switch ($type) {
            case IMAGETYPE_PNG:
                return @imagecreatefrompng($path);
            case IMAGETYPE_JPEG:
                return @imagecreatefromjpeg($path);
            case IMAGETYPE_GIF:
                return @imagecreatefromgif($path);
            case IMAGETYPE_WEBP:
                return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
            default:
                return false;
        }
    }
}
