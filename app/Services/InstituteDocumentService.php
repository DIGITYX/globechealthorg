<?php

namespace App\Services;

use App\Models\InstituteDocument;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;

class InstituteDocumentService
{
    public function issue(string $instituteCode, string $documentType, ?string $scope = null, ?string $serialPrefix = null, array $metadata = []): InstituteDocument
    {
        $identity = [
            'institute_code' => $instituteCode,
            'document_type' => $documentType,
            'document_scope' => $scope,
            'document_version' => 1,
        ];

        $existing = InstituteDocument::where($identity)->first();
        if ($existing) {
            return $existing;
        }

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                return DB::transaction(function () use ($identity, $serialPrefix, $metadata) {
                    $serial = $this->nextSerial();
                    $certificateNo = 'AFF/' . date('Y') . '/' . $serial;
                    return InstituteDocument::create($identity + [
                        'serial_no' => $serial,
                        'certificate_no' => $certificateNo,
                        'barcode_value' => 'AFF-' . Str::upper(Str::random(18)),
                        'qr_token' => (string) Str::uuid(),
                        'metadata' => $metadata,
                        'issued_at' => now(),
                    ]);
                });
            } catch (QueryException $exception) {
                $existing = InstituteDocument::where($identity)->first();
                if ($existing) {
                    return $existing;
                }
                if ($attempt === 2) {
                    throw $exception;
                }
            }
        }

        throw new \RuntimeException('Unable to issue institute document.');
    }

    public function barcodeImage(InstituteDocument $document): string
    {
        $generator = new BarcodeGeneratorPNG();
        return base64_encode($generator->getBarcode($document->barcode_value, $generator::TYPE_CODE_128));
    }

    public function qrImage(InstituteDocument $document): string
    {
        $image = (new QRCode())->render(route('institute-document-verify', $document->qr_token));
        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    /**
     * Raster (PNG) QR code. Use for cards exported to image via html2canvas,
     * which cannot rasterize SVG-in-<img>. Returns raw base64 (no data URI prefix).
     */
    public function qrImagePng(InstituteDocument $document): string
    {
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64'    => true,
            'scale'           => 6,
        ]);
        $image = (new QRCode($options))->render(route('institute-document-verify', $document->qr_token));
        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    private function nextSerial(): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $serial = (string) rand(10000, 99999);
            $exists = InstituteDocument::where('serial_no', $serial)->exists();
            if (!$exists) {
                return $serial;
            }
        }
        return DB::transaction(function () {
            $serial = (string) rand(10000, 99999);
            while (InstituteDocument::where('serial_no', $serial)->lockForUpdate()->exists()) {
                $serial = (string) rand(10000, 99999);
            }
            return $serial;
        });
    }
}
