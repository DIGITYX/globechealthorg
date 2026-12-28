<?php

namespace App\Http\Controllers;

use App\Support\LocalCode;
use Illuminate\Http\Request;

/**
 * Serves the QR codes and barcodes printed on certificates, marksheets, transcripts
 * and ID cards, from this server instead of quickchart.io.
 *
 * The URL shape deliberately matches the one it replaces (/qr?text=, /barcode?type=&text=)
 * so the 31 views that print these only needed the host removed, not rewriting. Keeping
 * them as a same-origin image also stops html2canvas tainting the canvas on PDF exports.
 *
 * Student names and enrollment numbers appear in these query strings, so the request is
 * never written to the access log (see the Nginx location) and nothing is persisted here.
 */
class CodeImageController extends Controller
{
    public function qr(Request $request)
    {
        $text = (string) $request->query('text', '');
        $size = (int) $request->query('size', 0);

        return $this->png(LocalCode::qrPng($text, $size > 0 ? min(600, $size) : 0));
    }

    public function barcode(Request $request)
    {
        $text = (string) $request->query('text', '');
        $type = (string) $request->query('type', 'code39');

        return $this->png(LocalCode::barcodePng($text, $type));
    }

    private function png(string $bytes)
    {
        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            // Same text always yields the same image, so let the browser keep it.
            'Cache-Control' => 'public, max-age=2592000, immutable',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
