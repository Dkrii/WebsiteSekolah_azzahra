<?php

namespace App\Http\Controllers;

use App\Services\ProgramService;

class ProgramController extends Controller
{
    protected ProgramService $programService;

    public function __construct(ProgramService $programService)
    {
        $this->programService = $programService;
    }

    public function index()
    {
        $ekskuls = $this->programService->getActiveEkskuls();
        $events = $this->programService->getUpcomingEvents(30);

        return view('program', compact('ekskuls', 'events'));
    }
}
