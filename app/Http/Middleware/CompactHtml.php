<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Makes a big HTML page lighter: removes line indentation and empty lines.
 * The browser shows the page exactly the same. Text inside <pre> and <textarea>
 * is left untouched. Used on the admin and centre dashboards.
 */
class CompactHtml
{
    // Only these keep their spacing. Scripts and styles are compacted too: indentation
    // at the start of a line never changes what JavaScript or CSS means (a line break stays).
    private const KEEP = ['pre', 'textarea'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $type = (string) $response->headers->get('Content-Type', 'text/html');
        if ($response->getStatusCode() !== 200 || !str_contains($type, 'text/html') || !method_exists($response, 'getContent')
            || $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse || $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) {
            return $response;
        }
        $html = (string) $response->getContent();
        if ($html !== '') {
            $response->setContent(self::compact($html));
        }

        return $response;
    }

    public static function compact(string $html): string
    {
        $out = '';
        $pos = 0;
        $len = strlen($html);
        $lower = strtolower($html);
        while ($pos < $len) {
            // Next protected block.
            $next = $len;
            $tag = null;
            foreach (self::KEEP as $t) {
                $p = strpos($lower, '<' . $t, $pos);
                if ($p !== false && $p < $next) {
                    $c = $lower[$p + strlen($t) + 1] ?? '';
                    if ($c === '>' || $c === ' ' || $c === "\n" || $c === "\t" || $c === "\r") {
                        $next = $p;
                        $tag = $t;
                    }
                }
            }
            $out .= self::squeeze(substr($html, $pos, $next - $pos));
            if ($tag === null) {
                break;
            }
            $end = strpos($lower, '</' . $tag, $next);
            $end = $end === false ? $len : (strpos($lower, '>', $end) ?: $len - 1) + 1;
            $out .= substr($html, $next, $end - $next);
            $pos = $end;
        }

        return $out;
    }

    /** Plain HTML: drop indentation and empty lines (a line break stays, so words never join). */
    private static function squeeze(string $s): string
    {
        return preg_replace(['/\r\n?/', '/\n[ \t]+/', '/\n{2,}/'], ["\n", "\n", "\n"], $s) ?? $s;
    }
}
