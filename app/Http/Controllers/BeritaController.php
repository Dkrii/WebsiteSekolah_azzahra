<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Services\BeritaService;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    protected BeritaService $beritaService;

    public function __construct(BeritaService $beritaService)
    {
        $this->beritaService = $beritaService;
    }

    public function index(Request $request)
    {
        $category = strtolower((string) $request->query('category', ''));
        $category = in_array($category, Berita::allowedCategories(), true) ? $category : null;

        if ($category) {
            $articles = $this->beritaService->getByCategory($category);
        } else {
            $articles = $this->beritaService->getPublished();
        }

        $popular = $this->beritaService->getPopular(3);

        return view('berita.index', compact('articles', 'popular', 'category'));
    }

    public function show(string $slug)
    {
        $article = $this->beritaService->getBySlug($slug);
        $related = $this->beritaService->getPopular(3);

        return view('berita.show', compact('article', 'related'));
    }
}
