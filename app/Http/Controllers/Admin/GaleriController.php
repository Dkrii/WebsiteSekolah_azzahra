<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GaleriService;
use App\Models\GaleriAlbum;
use App\Models\GaleriVideo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GaleriController extends Controller
{
    protected GaleriService $galeriService;

    public function __construct(GaleriService $galeriService)
    {
        $this->galeriService = $galeriService;
    }

    public function index()
    {
        $albums = GaleriAlbum::withCount(['photos', 'videos'])->latest()->paginate(15);
        return view('admin.galeri.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('galeri_albums', 'title')],
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:50',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'event_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $data = collect($validated)->except('cover_image')->all();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover_image')) {
            $data['cover_url'] = $request->file('cover_image')->store('galeri-covers', 'public');
        }

        $this->galeriService->storeAlbum($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Album berhasil ditambahkan.');
    }

    public function edit(GaleriAlbum $galeri)
    {
        $galeri->load(['photos', 'videos']);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, GaleriAlbum $galeri)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('galeri_albums', 'title')->ignore($galeri->id),
            ],
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:50',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_cover' => 'nullable|boolean',
            'event_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $data = collect($validated)->except(['cover_image', 'remove_cover'])->all();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_cover')) {
            $data['cover_url'] = null;
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_url'] = $request->file('cover_image')->store('galeri-covers', 'public');
        }

        $this->galeriService->updateAlbum($galeri, $data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(GaleriAlbum $galeri)
    {
        $this->galeriService->deleteAlbum($galeri);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Album berhasil dihapus.');
    }

    public function storeVideo(Request $request, GaleriAlbum $galeri)
    {
        $validated = $request->validate([
            'video_url' => 'required|url|max:500',
            'title' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $galeri->videos()->create([
            'video_url' => $validated['video_url'],
            'title' => $validated['title'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.galeri.edit', $galeri)
            ->with('success', 'Video berhasil ditambahkan.');
    }

    public function destroyVideo(GaleriAlbum $galeri, GaleriVideo $video)
    {
        if ((int) $video->album_id !== (int) $galeri->id) {
            abort(404);
        }

        $video->delete();

        return redirect()->route('admin.galeri.edit', $galeri)
            ->with('success', 'Video berhasil dihapus.');
    }
}
