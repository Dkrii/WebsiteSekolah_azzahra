<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Services\RegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationController extends Controller
{
    private const EXPORT_CACHE_PREFIX = 'pendaftaran-export:';
    private const EXPORT_CACHE_TTL_MINUTES = 10;
    private const EXPORT_TYPE_MAIN = 'main';
    private const EXPORT_TYPE_PHOTO = 'photo';

    protected RegistrationService $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    public function index(Request $request)
    {
        abort_unless($request->user()?->can('ppdb.view'), 403);

        $status = $request->query('status');
        $registrations = $this->registrationService->getByStatus($status);

        return view('admin.pendaftaran.index', compact('registrations', 'status'));
    }

    public function show(int $id)
    {
        abort_unless(auth()->user()?->can('ppdb.view'), 403);

        $registration = $this->registrationService->getById($id);

        return view('admin.pendaftaran.show', compact('registration'));
    }

    public function updateStatus(Request $request, int $id)
    {
        abort_unless($request->user()?->can('ppdb.update-status'), 403);

        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
        ]);

        $this->registrationService->updateStatus($id, $request->input('status'));

        return redirect()->route('admin.pendaftaran.show', $id)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function export(Request $request)
    {
        abort_unless($request->user()?->can('ppdb.export'), 403);

        $validated = $request->validate([
            'status' => 'nullable|in:pending,reviewed,accepted,rejected',
            'format' => 'nullable|in:csv,docx',
        ]);

        $status = $validated['status'] ?? null;
        $format = $validated['format'] ?? 'csv';
        $rows = $this->registrationService->getForExport($status);
        $timestamp = now()->format('Ymd-His');
        $statusSegment = $status ?: 'semua';

        $mainExport = $this->buildMainExportPayload($rows, $statusSegment, $timestamp, $format);
        $photoPdf = $this->buildPhotoPdfPayload($rows, $statusSegment, $timestamp);

        if ($photoPdf === null) {
            return $this->downloadInlinePayload($mainExport);
        }

        $token = $this->storeExportBundle([
            self::EXPORT_TYPE_MAIN => $mainExport,
            self::EXPORT_TYPE_PHOTO => $photoPdf,
        ]);

        return response()->view('admin.pendaftaran.export-download', [
            'formatLabel' => strtoupper($format),
            'downloadUrls' => [
                route('admin.pendaftaran.export.file', ['token' => $token, 'type' => self::EXPORT_TYPE_MAIN]),
                route('admin.pendaftaran.export.file', ['token' => $token, 'type' => self::EXPORT_TYPE_PHOTO]),
            ],
        ]);
    }

    public function downloadExportFile(Request $request, string $token, string $type): BinaryFileResponse
    {
        abort_unless($request->user()?->can('ppdb.export'), 403);
        abort_unless(in_array($type, [self::EXPORT_TYPE_MAIN, self::EXPORT_TYPE_PHOTO], true), 404);

        $bundle = Cache::get($this->exportCacheKey($token));
        abort_if(! is_array($bundle), 404);
        abort_if(! isset($bundle[$type]) || ! is_array($bundle[$type]), 404);

        $file = $bundle[$type];
        $path = $file['path'] ?? null;
        $filename = $file['filename'] ?? null;
        $mime = $file['mime'] ?? null;
        abort_if(! is_string($path) || ! is_string($filename) || ! is_string($mime), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return response()->download(
            Storage::disk('local')->path($path),
            $filename,
            ['Content-Type' => $mime]
        );
    }

    private function buildMainExportPayload(Collection $rows, string $statusSegment, string $timestamp, string $format): array
    {
        if ($format === 'docx') {
            return [
                'filename' => "pendaftaran-{$statusSegment}-{$timestamp}.docx",
                'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'content' => $this->buildDocxContent($rows),
            ];
        }

        return [
            'filename' => "pendaftaran-{$statusSegment}-{$timestamp}.csv",
            'mime' => 'text/csv; charset=UTF-8',
            'content' => $this->buildCsvContent($rows),
        ];
    }

    private function buildPhotoPdfPayload(Collection $rows, string $statusSegment, string $timestamp): ?array
    {
        $photos = $this->collectPhotoEntries($rows);
        if ($photos === []) {
            return null;
        }

        return [
            'filename' => "foto-anak-{$statusSegment}-{$timestamp}.pdf",
            'mime' => 'application/pdf',
            'content' => $this->buildSimplePhotoPdf($photos),
        ];
    }

    private function downloadInlinePayload(array $payload)
    {
        return response($payload['content'], 200, [
            'Content-Type' => $payload['mime'],
            'Content-Disposition' => 'attachment; filename="' . $payload['filename'] . '"',
        ]);
    }

    private function exportHeaders(): array
    {
        return [
            'Nama Anak',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'Nomor HP Utama',
            'No Ayah',
            'No Ibu',
        ];
    }

    private function exportColumnWidths(): array
    {
        // A4 landscape with moderate margins, total width ~= 15400 twips.
        return [1800, 1800, 1700, 1700, 3200, 2200, 1500, 1500];
    }

    private function mapExportRow(Pendaftaran $row): array
    {
        $genderLabel = match ($row->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => '-',
        };

        return [
            $this->normalizeExportValue($row->child_name),
            $this->normalizeExportValue($row->birth_place),
            $this->normalizeExportValue(optional($row->birth_date)->format('d-m-Y')),
            $this->normalizeExportValue($genderLabel),
            $this->normalizeExportValue($row->address),
            $this->normalizeExportValue($row->orangTua->phone ?? null),
            $this->normalizeExportValue($row->orangTua->father_phone ?? null),
            $this->normalizeExportValue($row->orangTua->mother_phone ?? null),
        ];
    }

    private function normalizeExportValue(mixed $value): string
    {
        $stringValue = trim((string) ($value ?? ''));
        if ($stringValue === '') {
            return '-';
        }

        $stringValue = str_replace(["\r\n", "\r", "\n", "\t"], ' ', $stringValue);
        $stringValue = preg_replace('/\s{2,}/u', ' ', $stringValue) ?? $stringValue;

        return $stringValue;
    }

    private function buildCsvContent(Collection $rows): string
    {
        $output = fopen('php://temp', 'r+');
        fwrite($output, "\xEF\xBB\xBF");
        // Hint for Excel so columns are split correctly on first open.
        fwrite($output, "sep=,\r\n");
        fputcsv($output, $this->exportHeaders(), ',', '"', '\\');

        foreach ($rows as $row) {
            $values = array_map(
                fn ($value) => $this->safeSpreadsheetCell($value),
                $this->mapExportRow($row)
            );

            fputcsv($output, $values, ',', '"', '\\');
        }

        rewind($output);
        $csvContent = stream_get_contents($output) ?: '';
        fclose($output);

        return $csvContent;
    }

    private function buildDocxContent(Collection $rows): string
    {
        $tableRows = [
            $this->exportHeaders(),
            ...$rows->map(fn (Pendaftaran $row) => $this->mapExportRow($row))->all(),
        ];

        $tempDir = storage_path('app/temp/pendaftaran-exports');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempZipPath = $tempDir . '/' . Str::uuid() . '.zip';

        try {
            $zip = new \PharData($tempZipPath);
            $zip->addFromString('[Content_Types].xml', $this->docxContentTypesXml());
            $zip->addFromString('_rels/.rels', $this->docxRootRelsXml());
            $zip->addFromString('word/document.xml', $this->docxDocumentXml($tableRows));
            unset($zip);

            $content = file_get_contents($tempZipPath);
            if ($content === false) {
                throw new \RuntimeException('Gagal membaca file DOCX sementara.');
            }

            return $content;
        } finally {
            if (is_file($tempZipPath)) {
                @unlink($tempZipPath);
            }
        }
    }

    private function docxContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '</Types>';
    }

    private function docxRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';
    }

    private function docxDocumentXml(array $rows): string
    {
        $columnWidths = $this->exportColumnWidths();
        $tableWidth = array_sum($columnWidths);
        $tableGridXml = '';
        foreach ($columnWidths as $columnWidth) {
            $tableGridXml .= '<w:gridCol w:w="' . $columnWidth . '"/>';
        }

        $rowXml = '';
        foreach ($rows as $rowIndex => $row) {
            $isHeaderRow = $rowIndex === 0;
            $cellXml = '';

            foreach ($columnWidths as $columnIndex => $columnWidth) {
                $value = $this->normalizeExportValue($row[$columnIndex] ?? '-');
                $escapedValue = htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $isCenterAligned = in_array($columnIndex, [2, 3, 5, 6, 7], true);
                $paragraphAlignment = $isCenterAligned
                    ? '<w:jc w:val="center"/>'
                    : '<w:jc w:val="left"/>';
                $fontSize = $isHeaderRow ? '21' : '20';

                $cellXml .= '<w:tc>'
                    . '<w:tcPr>'
                    . '<w:tcW w:w="' . $columnWidth . '" w:type="dxa"/>'
                    . '<w:vAlign w:val="top"/>'
                    . ($isHeaderRow ? '<w:shd w:val="clear" w:color="auto" w:fill="EDEDED"/>' : '')
                    . '</w:tcPr>'
                    . '<w:p>'
                    . '<w:pPr>'
                    . $paragraphAlignment
                    . '<w:spacing w:before="0" w:after="60" w:line="240" w:lineRule="auto"/>'
                    . '</w:pPr>'
                    . '<w:r>'
                    . '<w:rPr>'
                    . ($isHeaderRow ? '<w:b/>' : '')
                    . '<w:sz w:val="' . $fontSize . '"/>'
                    . '</w:rPr>'
                    . '<w:t xml:space="preserve">' . $escapedValue . '</w:t>'
                    . '</w:r>'
                    . '</w:p>'
                    . '</w:tc>';
            }

            $rowXml .= '<w:tr>' . $cellXml . '</w:tr>';
        }

        $generatedAt = htmlspecialchars(now()->format('d-m-Y H:i'), ENT_XML1 | ENT_COMPAT, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body>'
            . '<w:p>'
            . '<w:pPr><w:spacing w:after="140"/></w:pPr>'
            . '<w:r><w:rPr><w:b/><w:sz w:val="30"/></w:rPr><w:t>Data Pendaftaran Siswa</w:t></w:r>'
            . '</w:p>'
            . '<w:p>'
            . '<w:pPr><w:spacing w:after="180"/></w:pPr>'
            . '<w:r><w:rPr><w:sz w:val="18"/></w:rPr><w:t>Dibuat pada: ' . $generatedAt . '</w:t></w:r>'
            . '</w:p>'
            . '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . $tableWidth . '" w:type="dxa"/>'
            . '<w:jc w:val="center"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . '<w:tblCellMar>'
            . '<w:top w:w="80" w:type="dxa"/>'
            . '<w:left w:w="90" w:type="dxa"/>'
            . '<w:bottom w:w="80" w:type="dxa"/>'
            . '<w:right w:w="90" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '<w:tblBorders>'
            . '<w:top w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '<w:left w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '<w:right w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '<w:insideH w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '<w:insideV w:val="single" w:sz="8" w:space="0" w:color="auto"/>'
            . '</w:tblBorders>'
            . '</w:tblPr>'
            . '<w:tblGrid>' . $tableGridXml . '</w:tblGrid>'
            . $rowXml
            . '</w:tbl>'
            . '<w:sectPr>'
            . '<w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/>'
            . '<w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720" w:header="708" w:footer="708" w:gutter="0"/>'
            . '</w:sectPr>'
            . '</w:body>'
            . '</w:document>';
    }

    private function collectPhotoEntries(Collection $rows): array
    {
        $photos = [];

        foreach ($rows as $row) {
            $photoPath = $this->resolvePhotoPath($row->photo_url);
            if (! $photoPath || ! is_file($photoPath)) {
                continue;
            }

            $binary = @file_get_contents($photoPath);
            if ($binary === false) {
                continue;
            }

            $image = @imagecreatefromstring($binary);
            if (! $image) {
                continue;
            }

            $width = imagesx($image);
            $height = imagesy($image);
            if ($width <= 0 || $height <= 0) {
                imagedestroy($image);
                continue;
            }

            ob_start();
            imagejpeg($image, null, 85);
            $jpegBinary = ob_get_clean();
            imagedestroy($image);

            if (! is_string($jpegBinary) || $jpegBinary === '') {
                continue;
            }

            $photos[] = [
                'name' => $row->child_name ?: 'Tanpa Nama',
                'jpeg' => $jpegBinary,
                'width' => $width,
                'height' => $height,
            ];
        }

        return $photos;
    }

    private function resolvePhotoPath(?string $photoUrl): ?string
    {
        if (! $photoUrl || filter_var($photoUrl, FILTER_VALIDATE_URL)) {
            return null;
        }

        $normalizedPath = ltrim($photoUrl, '/');
        $publicDisk = Storage::disk('public');

        if ($publicDisk->exists($normalizedPath)) {
            return $publicDisk->path($normalizedPath);
        }

        if (str_starts_with($normalizedPath, 'storage/')) {
            $storageRelativePath = substr($normalizedPath, strlen('storage/'));
            if ($publicDisk->exists($storageRelativePath)) {
                return $publicDisk->path($storageRelativePath);
            }
        }

        $publicPath = public_path($normalizedPath);
        if (is_file($publicPath)) {
            return $publicPath;
        }

        return null;
    }

    private function buildSimplePhotoPdf(array $photos): string
    {
        $objects = [];
        $fontObjectNumber = $this->appendPdfObject($objects, '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
        $pagesObjectNumber = $this->appendPdfObject($objects, '<< /Type /Pages /Count 0 /Kids [] >>');
        $pageObjectNumbers = [];

        $pageWidth = 595.28;
        $pageHeight = 841.89;
        $imageAreaWidth = 515.28;
        $imageAreaHeight = 640.0;
        $imageAreaBottom = 80.0;

        foreach ($photos as $index => $photo) {
            $imageObjectNumber = $this->appendPdfObject(
                $objects,
                $this->pdfImageObject($photo['jpeg'], (int) $photo['width'], (int) $photo['height'])
            );

            $width = (float) $photo['width'];
            $height = (float) $photo['height'];
            $scale = min($imageAreaWidth / $width, $imageAreaHeight / $height, 1.0);
            $drawWidth = $width * $scale;
            $drawHeight = $height * $scale;
            $drawX = ($pageWidth - $drawWidth) / 2;
            $drawY = $imageAreaBottom + (($imageAreaHeight - $drawHeight) / 2);

            $imageName = 'Im' . ($index + 1);
            $caption = $this->escapePdfText('Nama Anak: ' . ($photo['name'] ?? 'Tanpa Nama'));
            $contentStream = "BT /F1 14 Tf 40 804 Td ({$caption}) Tj ET\n"
                . "q\n"
                . $this->pdfNumber($drawWidth) . " 0 0 " . $this->pdfNumber($drawHeight) . ' '
                . $this->pdfNumber($drawX) . ' ' . $this->pdfNumber($drawY) . " cm\n"
                . "/{$imageName} Do\n"
                . 'Q';

            $contentObjectNumber = $this->appendPdfObject(
                $objects,
                $this->pdfStreamObject($contentStream)
            );

            $pageObjectNumber = $this->appendPdfObject(
                $objects,
                '<< /Type /Page'
                . " /Parent {$pagesObjectNumber} 0 R"
                . " /MediaBox [0 0 {$this->pdfNumber($pageWidth)} {$this->pdfNumber($pageHeight)}]"
                . " /Resources << /Font << /F1 {$fontObjectNumber} 0 R >> /XObject << /{$imageName} {$imageObjectNumber} 0 R >> >>"
                . " /Contents {$contentObjectNumber} 0 R"
                . ' >>'
            );

            $pageObjectNumbers[] = $pageObjectNumber;
        }

        $pageReferences = implode(' ', array_map(fn (int $number) => "{$number} 0 R", $pageObjectNumbers));
        $objects[$pagesObjectNumber - 1] = '<< /Type /Pages /Count ' . count($pageObjectNumbers) . " /Kids [ {$pageReferences} ] >>";

        $catalogObjectNumber = $this->appendPdfObject(
            $objects,
            "<< /Type /Catalog /Pages {$pagesObjectNumber} 0 R >>"
        );

        return $this->renderPdfDocument($objects, $catalogObjectNumber);
    }

    private function pdfImageObject(string $jpegBinary, int $width, int $height): string
    {
        return '<< /Type /XObject /Subtype /Image /Width ' . $width
            . ' /Height ' . $height
            . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($jpegBinary)
            . " >>\nstream\n" . $jpegBinary . "\nendstream";
    }

    private function pdfStreamObject(string $stream): string
    {
        return '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
    }

    private function appendPdfObject(array &$objects, string $content): int
    {
        $objects[] = $content;

        return count($objects);
    }

    private function renderPdfDocument(array $objects, int $catalogObjectNumber): string
    {
        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $objectNumber = $index + 1;
            $offsets[$objectNumber] = strlen($pdf);
            $pdf .= $objectNumber . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= 'xref' . "\n";
        $pdf .= '0 ' . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= 'trailer' . "\n";
        $pdf .= '<< /Size ' . (count($objects) + 1) . " /Root {$catalogObjectNumber} 0 R >>\n";
        $pdf .= 'startxref' . "\n";
        $pdf .= $xrefOffset . "\n";
        $pdf .= '%%EOF';

        return $pdf;
    }

    private function pdfNumber(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return $formatted !== '' ? $formatted : '0';
    }

    private function escapePdfText(string $value): string
    {
        $encoded = iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $value);
        $encoded = $encoded === false ? $value : $encoded;

        return str_replace(
            ['\\', '(', ')', "\r", "\n"],
            ['\\\\', '\\(', '\\)', ' ', ' '],
            $encoded
        );
    }

    private function storeExportBundle(array $payloads): string
    {
        $token = (string) Str::uuid();
        $bundle = [];

        foreach ($payloads as $type => $payload) {
            $path = "temp/pendaftaran-exports/{$token}/{$payload['filename']}";
            Storage::disk('local')->put($path, $payload['content']);

            $bundle[$type] = [
                'path' => $path,
                'filename' => $payload['filename'],
                'mime' => $payload['mime'],
            ];
        }

        Cache::put(
            $this->exportCacheKey($token),
            $bundle,
            now()->addMinutes(self::EXPORT_CACHE_TTL_MINUTES)
        );

        return $token;
    }

    private function exportCacheKey(string $token): string
    {
        return self::EXPORT_CACHE_PREFIX . $token;
    }

    private function safeSpreadsheetCell(mixed $value): string
    {
        $stringValue = (string) $value;
        $trimmedValue = ltrim($stringValue);

        if ($trimmedValue !== '' && preg_match('/^[=\-+@]/', $trimmedValue) === 1) {
            return "'" . $stringValue;
        }

        return $stringValue;
    }
}
