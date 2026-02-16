<?php

namespace App\Services;

use App\Models\SchoolProfile;
use App\Models\Guru;
use App\Models\Prestasi;

class ProfilService
{
    /**
     * Get the school profile (first record).
     */
    public function getSchoolProfile()
    {
        return SchoolProfile::first();
    }

    /**
     * Get all active teachers ordered by sort_order.
     */
    public function getActiveTeachers()
    {
        return Guru::active()->ordered()->get();
    }

    /**
     * Get active teachers with pagination.
     */
    public function getActiveTeachersPaginated(int $perPage = 8)
    {
        return Guru::active()
            ->ordered()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get all achievements.
     */
    public function getAchievements()
    {
        return Prestasi::orderByDesc('year')->get();
    }
}
