<?php

namespace App\Services;

use App\Models\Ekskul;
use App\Models\Kegiatan;

class ProgramService
{
    /**
     * Get active extracurricular activities.
     */
    public function getActiveEkskuls()
    {
        return Ekskul::active()->get();
    }

    /**
     * Get upcoming events/agenda.
     */
    public function getUpcomingEvents(int $limit = 5)
    {
        return Kegiatan::upcoming()->limit($limit)->get();
    }
}
