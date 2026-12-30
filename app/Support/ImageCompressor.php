<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Stores an uploaded image on the public disk in a web-friendly size.
 *
 * Large photos are scaled down so the longest side is at most $maxSide pixels.
 * Opaque images are saved as JPEG; images with transparency stay PNG.
 * If anything goes wrong, or the result would not be smaller, the original
 * file is stored unchanged, so an upload never fails because of compression.
 */
class ImageCompressor
{
    public static function storePublic(UploadedFile $file, string $directory, int $maxSide = 1000, int $jpegQuality = 82): string
    {
        try {
            $compressed = self::compress($file->getRealPath(), $maxSide, $jpegQuality);
        } catch (Throwable $e) {
            report($e);
            $compressed = null;
        }

        if ($compressed === null || strlen($compressed['data']) >= (int) $file->getSize()) {
            return $file->store($directory, 'public');
        }

        $path = trim($directory, '/') . '/' . Str::random(40) . '.' . $compressed['ext'];
        Storage::disk('public')->put($path, $compressed['data']);

        return $path;
    }

    /**
     * A small copy of an image already on the public disk, for use in a card
     * or list where the full-size file would be wasted bandwidth. Returns the
     * stored path, or null when the thumbnail could not be made — the caller
     * then falls back to the full-size image, so a failure costs nothing.
     */
    public static function thumbnail(string $storedPath, int $maxSide = 420, int $jpegQuality = 72): ?string
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($storedPath)) {
            return null;
        }

        try {
            $compressed = self::compress($disk->path($storedPath), $maxSide, $jpegQuality);
        } catch (Throwable $e) {
            report($e);
            return null;
        }

        if ($compressed === null) {
            return null;
        }

        $directory = trim(dirname($storedPath), './');
        $path = ($directory !== '' ? $directory . '/' : '') . 'thumb-' . Str::random(40) . '.' . $compressed['ext'];
        $disk->put($path, $compressed['data']);

        return $path;
    }

    /** @return array{data: string, ext: string}|null */
    private static function compress(string $source, int $maxSide, int $jpegQuality): ?array
    {
        if (!function_exists('imagecreatefromstring')) {
            return null;
        }

        $info = @getimagesize($source);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));
        if (!$image) {
            return null;
        }

        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = min(1, $maxSide / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $keepAlpha = $info[2] !== IMAGETYPE_JPEG && self::hasTransparency($image, $width, $height);

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        if ($keepAlpha) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        } else {
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        }
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        $keepAlpha ? imagepng($canvas, null, 9) : imagejpeg($canvas, null, $jpegQuality);
        $data = (string) ob_get_clean();

        imagedestroy($image);
        imagedestroy($canvas);

        return $data === '' ? null : ['data' => $data, 'ext' => $keepAlpha ? 'png' : 'jpg'];
    }

    private static function hasTransparency($image, int $width, int $height): bool
    {
        $step = max(1, (int) floor(min($width, $height) / 50));
        for ($x = 0; $x < $width; $x += $step) {
            for ($y = 0; $y < $height; $y += $step) {
                if (((imagecolorat($image, $x, $y) >> 24) & 0x7F) > 0) {
                    return true;
                }
            }
        }

        return false;
    }
}
