<?php

namespace App\Http\Controllers;

use App\Support\PanelSecurity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Installable panels (PWA): the web app manifest, its icons, the start page
 * and the page shown when there is no internet.
 */
class PwaController extends Controller
{
    private const SIZES = [192, 512];
    private const DASHBOARD = ['admin' => 'admindashboard', 'center' => 'center-dashboard', 'staff' => 'staff-dashboard'];

    public function manifest()
    {
        $t = brand_tenant();
        $short = (string) ($t?->short_name ?: config('organization.short', 'GAHSC'));
        $icons = [];
        foreach (self::SIZES as $s) {
            $icons[] = ['src' => route('pwa-icon', [$s, 'any']) . '?v=' . $this->iconVersion(), 'sizes' => "{$s}x{$s}", 'type' => 'image/png', 'purpose' => 'any'];
            $icons[] = ['src' => route('pwa-icon', [$s, 'maskable']) . '?v=' . $this->iconVersion(), 'sizes' => "{$s}x{$s}", 'type' => 'image/png', 'purpose' => 'maskable'];
        }

        return response()->json([
            'id' => '/panel/app',
            'name' => $short . ' Panel',
            'short_name' => $short,
            'description' => 'Admin, study-centre and staff panel of ' . ($t?->name ?: config('organization.name.en')),
            'start_url' => '/panel/app?source=pwa',
            'scope' => '/',
            'display' => 'standalone',
            'display_override' => ['window-controls-overlay', 'standalone'],
            'orientation' => 'any',
            'background_color' => brand('soft', '#F9EFC8'),
            'theme_color' => brand('primary', '#7A0202'),
            'icons' => $icons,
            'shortcuts' => [
                ['name' => 'Dashboard', 'url' => '/panel/app', 'icons' => [['src' => route('pwa-icon', [192, 'any']), 'sizes' => '192x192']]],
                ['name' => 'Security', 'url' => '/panel/security'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'public, max-age=3600'], JSON_UNESCAPED_SLASHES);
    }

    /** Square PNG icon made from the logo (cached on disk). */
    public function icon(int $size, string $purpose)
    {
        abort_unless(in_array($size, self::SIZES, true) && in_array($purpose, ['any', 'maskable'], true), 404);
        $key = 'pwa/' . (brand_tenant()?->id ?? 'main') . "-$size-$purpose-" . $this->iconVersion() . '.png';
        $disk = Storage::disk('local');
        if (!$disk->exists($key)) {
            $disk->put($key, $this->draw($size, $purpose));
        }

        return response($disk->get($key), 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'public, max-age=2592000']);
    }

    /** Start page of the installed app: the dashboard of whoever is signed in. */
    public function app()
    {
        $a = PanelSecurity::actor();
        if ($a) {
            return redirect()->route(self::DASHBOARD[$a['guard']]);
        }

        return view('pwa.start');
    }

    /** The service worker, at the site root so it can serve the whole site. */
    public function worker()
    {
        $src = (string) file_get_contents(resource_path('pwa/sw.js'));
        $version = substr(md5($src . '|' . config('app.key')), 0, 10);

        return response("const VERSION = '$version';
" . $src, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'no-cache',
            'Service-Worker-Allowed' => '/',
        ]);
    }

    public function offline()
    {
        return response()->view('pwa.offline')->header('Cache-Control', 'public, max-age=86400');
    }

    private function logoPath(): ?string
    {
        $t = brand_tenant();
        if ($t && $t->logo_path) {
            $p = storage_path('app/public/' . ltrim($t->logo_path, '/'));

            return is_file($p) ? $p : null;
        }
        $p = public_path('assets/images/logo-web.png');

        return $t ? null : (is_file($p) ? $p : null);
    }

    private function iconVersion(): string
    {
        $p = $this->logoPath();

        return substr(md5(($p ?? 'none') . '|' . ($p ? filemtime($p) : 0) . '|' . brand('primary', '#7A0202')), 0, 8);
    }

    private function draw(int $size, string $purpose): string
    {
        $img = imagecreatetruecolor($size, $size);
        imagealphablending($img, true);
        [$r, $g, $b] = sscanf(ltrim(brand('soft', '#F9EFC8'), '#'), '%02x%02x%02x');
        imagefill($img, 0, 0, imagecolorallocate($img, $purpose === 'maskable' ? $r : 255, $purpose === 'maskable' ? $g : 255, $purpose === 'maskable' ? $b : 255));
        $src = null;
        if ($p = $this->logoPath()) {
            $src = @imagecreatefromstring((string) file_get_contents($p));
        }
        if ($src) {
            $box = (int) round($size * ($purpose === 'maskable' ? 0.62 : 0.86));
            $w = imagesx($src);
            $h = imagesy($src);
            $scale = min($box / $w, $box / $h);
            $nw = (int) round($w * $scale);
            $nh = (int) round($h * $scale);
            imagecopyresampled($img, $src, intdiv($size - $nw, 2), intdiv($size - $nh, 2), 0, 0, $nw, $nh, $w, $h);
        } else {
            // No logo (an institute without one): a brand-coloured square with the short name's first letter.
            [$r, $g, $b] = sscanf(ltrim(brand('primary', '#7A0202'), '#'), '%02x%02x%02x');
            imagefill($img, 0, 0, imagecolorallocate($img, $r, $g, $b));
            $font = 5;
            $txt = mb_strtoupper(mb_substr((string) (brand_tenant()?->short_name ?: 'G'), 0, 1));
            $tmp = imagecreatetruecolor(imagefontwidth($font), imagefontheight($font));
            imagefill($tmp, 0, 0, imagecolorallocate($tmp, $r, $g, $b));
            imagestring($tmp, $font, 0, 0, $txt, imagecolorallocate($tmp, 255, 255, 255));
            $th = (int) round($size * 0.5);
            $tw = (int) round($th * imagefontwidth($font) / imagefontheight($font));
            imagecopyresampled($img, $tmp, intdiv($size - $tw, 2), intdiv($size - $th, 2), 0, 0, $tw, $th, imagefontwidth($font), imagefontheight($font));
        }
        ob_start();
        imagepng($img, null, 9);

        return (string) ob_get_clean();
    }
}
