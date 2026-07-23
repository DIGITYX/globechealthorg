<?php

namespace App\Services;

use App\Models\StudentDocument;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;

class StudentDocumentService
{
    public function issue(string $enrollmentNo, string $studentType, string $documentType, ?string $scope = null, ?string $serialPrefix = null, array $metadata = []): StudentDocument
    {
        $identity = [
            'enrollment_no' => $enrollmentNo,
            'student_type' => $studentType,
            'document_type' => $documentType,
            'document_scope' => $scope,
            'document_version' => 1,
        ];

        $existing = StudentDocument::where($identity)->first();
        if ($existing) {
            return $existing;
        }

        // The unique identity index is the final protection when two requests issue
        // the same document simultaneously.
        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                return DB::transaction(function () use ($identity, $serialPrefix, $metadata) {
                    return StudentDocument::create($identity + [
                        'serial_no' => $serialPrefix ? $this->nextSerial() : null,
                        'barcode_value' => 'DOC-' . Str::upper(Str::random(18)),
                        'qr_token' => (string) Str::uuid(),
                        'metadata' => $metadata,
                        'issued_at' => now(),
                    ]);
                });
            } catch (QueryException $exception) {
                $existing = StudentDocument::where($identity)->first();
                if ($existing) {
                    return $existing;
                }
                if ($attempt === 2) {
                    throw $exception;
                }
            }
        }

        throw new \RuntimeException('Unable to issue student document.');
    }

    public function issueIdCard(string $enrollmentNo, string $studentType, array $metadata = []): StudentDocument
    {
        $identity = ['enrollment_no' => $enrollmentNo, 'student_type' => $studentType, 'document_type' => 'id_card', 'document_scope' => null, 'document_version' => 1];

        return StudentDocument::firstOrCreate($identity, $identity + [
            'barcode_value' => $enrollmentNo,
            'qr_token' => (string) Str::uuid(),
            'metadata' => $metadata,
            'issued_at' => now(),
        ]);
    }

    public function barcodeImage(StudentDocument $document): string
    {
        $generator = new BarcodeGeneratorPNG();
        return base64_encode($generator->getBarcode($document->barcode_value, $generator::TYPE_CODE_128));
    }

    public function qrImage(StudentDocument $document): string
    {
        $image = (new QRCode())->render(route('document-verify', $document->qr_token));
        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    /**
     * Raster (PNG) QR code. Use for cards/marksheets exported to image via
     * html2canvas, which cannot rasterize SVG-in-<img>. Returns raw base64.
     */
    public function qrImagePng(StudentDocument $document): string
    {
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64'    => true,
            'scale'           => 6,
        ]);
        $image = (new QRCode($options))->render(route('document-verify', $document->qr_token));
        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    private function nextSerial(): string
    {
        // Generate a unique random 5-digit number (10000-99999)
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $serial = (string) rand(10000, 99999);
            $exists = StudentDocument::where('serial_no', $serial)->exists();
            if (!$exists) {
                return $serial;
            }
        }
        // Fallback: extremely unlikely, but try one more with lock
        return DB::transaction(function () {
            $serial = (string) rand(10000, 99999);
            while (StudentDocument::where('serial_no', $serial)->lockForUpdate()->exists()) {
                $serial = (string) rand(10000, 99999);
            }
            return $serial;
        });
    }
}
