<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BeritaService;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BeritaController extends Controller
{
    protected BeritaService $beritaService;

    public function __construct(BeritaService $beritaService)
    {
        $this->beritaService = $beritaService;
    }

    public function index()
    {
        $articles = Berita::latest()->paginate(15);
        return view('admin.berita.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => ['required', 'string', Rule::in(Berita::allowedCategories())],
            'thumbnail_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = collect($validated)->except('thumbnail_image')->all();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_url'] = $request->file('thumbnail_image')->store('berita-thumbnails', 'public');
        }

        $this->beritaService->store($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => ['required', 'string', Rule::in(Berita::allowedCategories())],
            'thumbnail_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_thumbnail' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = collect($validated)->except(['thumbnail_image', 'remove_thumbnail'])->all();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_thumbnail')) {
            if ($berita->thumbnail_url && !Str::startsWith($berita->thumbnail_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete($berita->thumbnail_url);
            }
            $data['thumbnail_url'] = null;
        }

        if ($request->hasFile('thumbnail_image')) {
            if ($berita->thumbnail_url && !Str::startsWith($berita->thumbnail_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete($berita->thumbnail_url);
            }
            $data['thumbnail_url'] = $request->file('thumbnail_image')->store('berita-thumbnails', 'public');
        }

        $this->beritaService->update($berita, $data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->thumbnail_url && !Str::startsWith($berita->thumbnail_url, ['http://', 'https://'])) {
            Storage::disk('public')->delete($berita->thumbnail_url);
        }

        $this->beritaService->delete($berita);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
