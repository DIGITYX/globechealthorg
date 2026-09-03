<?php

namespace App\Services;

use App\Models\AddSign;
use App\Models\StudentDocument;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;

class StudentDocumentService
{
    /** Sign image fields stored on the Add Sign row (id=1). */
    private const SIGN_FIELDS = [
        'prepared_by', 'checked_by', 'examination_controller',
        'verified_by', 'director_academics', 'stamp_pic',
    ];

    /**
     * Freeze the current Add Sign images onto this document (marksheet /
     * id card / certificate). The images are COPIED into a dedicated snapshot
     * folder so later changes to Add Sign never alter already-issued documents.
     * Idempotent: a document that already has a snapshot is never overwritten.
     */
    public function freezeSigns(StudentDocument $document): void
    {
        $meta = is_array($document->metadata) ? $document->metadata : [];
        if (!empty($meta['signs']) && is_array($meta['signs'])) return;

        $sign = AddSign::first();
        if (!$sign) return;

        $snapshot = $this->snapshotPaths($document, $sign);
        if (!$snapshot) return;

        $meta['signs'] = $snapshot;
        $document->metadata = $meta;
        $document->save();
    }

    /**
     * Resolve the sign image path for every Add Sign field — the document's
     * frozen snapshot when one exists, otherwise the current Add Sign value.
     */
    public function signPaths(?StudentDocument $document = null): array
    {
        $sign = AddSign::first();
        $paths = [];
        foreach (self::SIGN_FIELDS as $field) {
            $paths[$field] = trim((string) ($sign->{$field} ?? ''));
        }
        if ($document) {
            $meta = is_array($document->metadata) ? $document->metadata : [];
            if (!empty($meta['signs']) && is_array($meta['signs'])) {
                foreach (self::SIGN_FIELDS as $field) {
                    if (!empty($meta['signs'][$field])) {
                        $paths[$field] = $meta['signs'][$field];
                    }
                }
            }
        }
        return $paths;
    }

    /**
     * Copy the current sign files into the snapshot folder (unique per doc id)
     * and return field => snapshot path. Falls back to the live path only if
     * the source file is missing.
     */
    private function snapshotPaths(StudentDocument $document, AddSign $sign): array
    {
        $storage = Storage::disk('public');
        $snapshot = [];
        foreach (self::SIGN_FIELDS as $field) {
            $rel = trim((string) ($sign->{$field} ?? ''));
            if ($rel === '') continue;
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION)) ?: 'png';
            $dest = 'signsnapshots/' . $document->id . '_' . $field . '.' . $ext;
            if ($storage->exists($rel) && !$storage->exists($dest)) {
                $storage->copy($rel, $dest);
            }
            $snapshot[$field] = $storage->exists($dest) ? $dest : $rel;
        }
        return $snapshot;
    }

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
