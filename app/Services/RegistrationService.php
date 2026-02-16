<?php

namespace App\Services;

use App\Models\EducationFee;
use App\Models\Pendaftaran;
use App\Models\OrangTua;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RegistrationService
{
    /**
     * Store a new registration with parent data.
     */
    public function store(array $childData, array $parentData, ?UploadedFile $photo = null): Pendaftaran
    {
        $storedPhotoPath = null;

        try {
            return DB::transaction(function () use ($childData, $parentData, $photo, &$storedPhotoPath) {
                if ($photo) {
                    $storedPhotoPath = $photo->store('pendaftaran/photos', 'public');
                    $childData['photo_url'] = $storedPhotoPath;
                }

                $childData['academic_year'] = $childData['academic_year'] ?? EducationFee::resolveAcademicYear();

                $pendaftaran = Pendaftaran::create($childData);

                $parentData['pendaftaran_id'] = $pendaftaran->id;
                OrangTua::create($parentData);

                return $pendaftaran->load('orangTua');
            });
        } catch (\Throwable $exception) {
            if ($storedPhotoPath) {
                Storage::disk('public')->delete($storedPhotoPath);
            }

            throw $exception;
        }
    }

    /**
     * Get registrations by status.
     */
    public function getByStatus(string $status = null)
    {
        $query = Pendaftaran::with('orangTua')->latest();

        if ($status) {
            $query->byStatus($status);
        }

        return $query->paginate(15);
    }

    /**
     * Update registration status.
     */
    public function updateStatus(int $id, string $status): Pendaftaran
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status' => $status,
        ]);

        return $pendaftaran->fresh();
    }

    /**
     * Get a single registration with parent data.
     */
    public function getById(int $id): Pendaftaran
    {
        return Pendaftaran::with('orangTua')->findOrFail($id);
    }

    /**
     * Get registration data for export (without pagination).
     */
    public function getForExport(?string $status = null): Collection
    {
        $query = Pendaftaran::with('orangTua')->latest();

        if ($status) {
            $query->byStatus($status);
        }

        return $query->get();
    }
}
