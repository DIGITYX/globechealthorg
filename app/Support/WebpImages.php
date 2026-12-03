<?php

namespace App\Support;

use Throwable;

/**
 * Smaller copies of the website's public images (JPEG / PNG) for browsers that
 * accept WebP. Each copy is written next to its image as "<file>.webp"; nginx
 * serves it in place of the original when the browser sends "Accept: image/webp"
 * (see deploy/nginx/gahsc-perf.conf). Originals are never changed. Wide images
 * are scaled down to MAX_WIDTH. A copy is kept only when it saves at least 10%.
 */
class WebpImages
{
    public const MAX_WIDTH = 1600;
    public const QUALITY = 80;

    /** Folders under public/ with images shown to visitors (uploads and site assets). */
    public static function folders(): array
    {
        $pub = public_path();
        $dirs = array_merge(
            glob($pub . '/storage/landing*', GLOB_ONLYDIR) ?: [],
            glob($pub . '/storage/t/*/landing*', GLOB_ONLYDIR) ?: [],
            [$pub . '/storage/institute_logos', $pub . '/storage/membership', $pub . '/assets/images'],
            glob($pub . '/storage/t/*/institute_logos', GLOB_ONLYDIR) ?: [],
        );

        return array_values(array_filter($dirs, 'is_dir'));
    }

    /** @return array{converted: int, skipped: int, failed: int, saved_bytes: int} */
    public static function run(int $limit = 400): array
    {
        if (!function_exists('imagewebp')) {
            return ['converted' => 0, 'skipped' => 0, 'failed' => 0, 'saved_bytes' => 0];
        }
        @ini_set('memory_limit', '768M');
        $stateFile = storage_path('app/webp-skip.json');
        $skip = is_file($stateFile) ? (json_decode((string) file_get_contents($stateFile), true) ?: []) : [];
        $out = ['converted' => 0, 'skipped' => 0, 'failed' => 0, 'saved_bytes' => 0];

        foreach (self::folders() as $dir) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if ($out['converted'] + $out['failed'] >= $limit) {
                    break 2;
                }
                $path = $f->getPathname();
                if (!preg_match('/\.(jpe?g|png)$/i', $path)) {
                    continue;
                }
                $mtime = $f->getMTime();
                $webp = $path . '.webp';
                if ((is_file($webp) && filemtime($webp) >= $mtime) || (($skip[$path] ?? null) === $mtime)) {
                    continue;
                }
                try {
                    $bytes = self::convert($path, $webp);
                    if ($bytes === null) {
                        $skip[$path] = $mtime;
                        $out['skipped']++;
                        @unlink($webp);
                    } else {
                        $out['converted']++;
                        $out['saved_bytes'] += $f->getSize() - $bytes;
                    }
                } catch (Throwable $e) {
                    $skip[$path] = $mtime;
                    $out['failed']++;
                }
            }
        }
        // Forget images that were deleted.
        $skip = array_filter($skip, fn ($m, $p) => is_file($p), ARRAY_FILTER_USE_BOTH);
        @file_put_contents($stateFile, json_encode($skip));

        return $out;
    }

    /** Write the WebP copy; returns its size, or null when it would not be at least 10% smaller. */
    private static function convert(string $src, string $dst): ?int
    {
        $info = @getimagesize($src);
        if (!$info || $info[0] < 1 || $info[0] * $info[1] > 40_000_000) {
            return null;
        }
        $img = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($src),
            IMAGETYPE_PNG => @imagecreatefrompng($src),
            default => false,
        };
        if (!$img) {
            return null;
        }
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $o = (int) (@exif_read_data($src)['Orientation'] ?? 1);
            $img = match ($o) { 3 => imagerotate($img, 180, 0), 6 => imagerotate($img, -90, 0), 8 => imagerotate($img, 90, 0), default => $img };
        }
        if (!imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        imagealphablending($img, false);
        imagesavealpha($img, true);
        if (imagesx($img) > self::MAX_WIDTH) {
            $scaled = imagescale($img, self::MAX_WIDTH, -1, IMG_BICUBIC);
            imagedestroy($img);
            $img = $scaled;
            imagealphablending($img, false);
            imagesavealpha($img, true);
        }
        $tmp = $dst . '.tmp';
        $ok = imagewebp($img, $tmp, self::QUALITY);
        imagedestroy($img);
        clearstatcache();
        $size = $ok && is_file($tmp) ? filesize($tmp) : 0;
        if (!$size || $size > 0.9 * filesize($src)) {
            @unlink($tmp);
            return null;
        }
        @chmod($tmp, 0644);
        rename($tmp, $dst);

        return $size;
    }
}
