<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use App\Services\BeritaService;

class HomeController extends Controller
{
    protected HomeService $homeService;
    protected BeritaService $beritaService;

    public function __construct(HomeService $homeService, BeritaService $beritaService)
    {
        $this->homeService = $homeService;
        $this->beritaService = $beritaService;
    }

    public function index()
    {
        $featuredNews = $this->homeService->getFeaturedNews(3);
        $upcomingEvents = $this->homeService->getUpcomingEvents(3);
        $achievements = $this->homeService->getAchievements();
        $stats = $this->homeService->getStats();

        return view('home', compact('featuredNews', 'upcomingEvents', 'achievements', 'stats'));
    }
}
