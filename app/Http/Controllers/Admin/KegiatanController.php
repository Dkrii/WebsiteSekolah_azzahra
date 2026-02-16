<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $scope = $request->query('scope', 'upcoming');
        $query = Kegiatan::query();

        if ($scope === 'upcoming') {
            $query->whereDate('event_date', '>=', today());
        } elseif ($scope === 'past') {
            $query->whereDate('event_date', '<', today());
        }

        $agendas = $query
            ->orderBy('event_date')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.kegiatan.index', compact('agendas', 'scope'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'event_date' => 'required|date',
            'photo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = collect($validated)->except('photo_image')->all();

        if ($request->hasFile('photo_image')) {
            $data['photo_url'] = $request->file('photo_image')->store('kegiatan-photos', 'public');
        }

        Kegiatan::create($data);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Agenda program berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'event_date' => 'required|date',
            'photo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_photo' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        $data = collect($validated)->except(['photo_image', 'remove_photo'])->all();

        if ($request->boolean('remove_photo')) {
            if ($kegiatan->photo_url && !Str::startsWith($kegiatan->photo_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete($kegiatan->photo_url);
            }
            $data['photo_url'] = null;
        }

        if ($request->hasFile('photo_image')) {
            if ($kegiatan->photo_url && !Str::startsWith($kegiatan->photo_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete($kegiatan->photo_url);
            }
            $data['photo_url'] = $request->file('photo_image')->store('kegiatan-photos', 'public');
        }

        $kegiatan->update($data);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Agenda program berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->photo_url && !Str::startsWith($kegiatan->photo_url, ['http://', 'https://'])) {
            Storage::disk('public')->delete($kegiatan->photo_url);
        }

        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Agenda program berhasil dihapus.');
    }
}
