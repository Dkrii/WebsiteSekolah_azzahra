<?php

namespace App\Http\Controllers;

use App\Services\GaleriService;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    protected GaleriService $galeriService;

    public function __construct(GaleriService $galeriService)
    {
        $this->galeriService = $galeriService;
    }

    public function index(Request $request)
    {
        $category = $request->query('category');
        $albums = $this->galeriService->getActiveAlbums($category);
        $categories = $this->galeriService->getActiveCategories();
        $videoHighlights = $this->galeriService->getHighlightAlbums(2);

        return view('galeri', compact('albums', 'category', 'categories', 'videoHighlights'));
    }

    public function show(Request $request, string $slug)
    {
        $album = $this->galeriService->getActiveAlbum($slug);
        $activeTab = strtolower((string) $request->query('tab', 'foto'));
        $activeTab = in_array($activeTab, ['foto', 'video'], true) ? $activeTab : 'foto';

        $photos = $album->photos()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(12, ['*'], 'foto_page')
            ->withQueryString();

        $videos = $album->videos()
            ->active()
            ->ordered()
            ->paginate(8, ['*'], 'video_page')
            ->withQueryString();

        return view('galeri.show', compact('album', 'photos', 'videos', 'activeTab'));
    }
}
