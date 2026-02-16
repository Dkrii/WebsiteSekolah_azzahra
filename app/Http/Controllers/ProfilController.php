<?php

namespace App\Http\Controllers;

use App\Services\ProfilService;
use Illuminate\View\View;

class ProfilController extends Controller
{
    protected ProfilService $profilService;

    public function __construct(ProfilService $profilService)
    {
        $this->profilService = $profilService;
    }

    public function index(): View
    {
        $profile = $this->profilService->getSchoolProfile();
        $teachers = $this->profilService->getActiveTeachers();
        $achievements = $this->profilService->getAchievements();

        return view('profil', compact('profile', 'teachers', 'achievements'));
    }

    public function teachers(): View
    {
        $profile = $this->profilService->getSchoolProfile();
        $teachers = $this->profilService->getActiveTeachersPaginated(8);

        return view('guru-staff', compact('profile', 'teachers'));
    }
}
