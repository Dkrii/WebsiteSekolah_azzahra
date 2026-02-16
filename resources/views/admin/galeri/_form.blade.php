@csrf
@if(isset($galeri))
    @method('PUT')
@endif

<div class="mb-3">
    <label class="form-label">Judul Album</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $galeri->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    @php
        $selectedCategory = old('category', $galeri->category ?? '');
        $categories = ['Pentas Seni', 'Kegiatan Kelas', 'Outing', 'Lomba', 'Wisuda', 'Lainnya'];
    @endphp
    <select name="category" class="form-select">
        <option value="">Pilih kategori</option>
        @foreach ($categories as $item)
            <option value="{{ $item }}" @selected($selectedCategory === $item)>{{ $item }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Sampul Album</label>
    <input type="file" name="cover_image" class="form-control" accept="image/*">
    <div class="form-text">Unggah gambar format JPG, PNG, atau WEBP (maksimal 2MB).</div>

    @if(isset($galeri) && $galeri->cover_url)
        @php
            $coverUrl = \App\Support\MediaUrl::resolve($galeri->cover_url);
        @endphp
        <div class="mt-2">
            <img src="{{ $coverUrl }}" alt="{{ $galeri->title }}" class="img-fluid rounded" style="max-height: 160px;">
        </div>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remove_cover">
            <label class="form-check-label" for="remove_cover">Hapus sampul saat ini</label>
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Kegiatan</label>
    <input type="date" name="event_date" class="form-control" value="{{ old('event_date', isset($galeri) && $galeri->event_date ? $galeri->event_date->format('Y-m-d') : '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="5">{{ old('description', $galeri->description ?? '') }}</textarea>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
        {{ old('is_active', isset($galeri) ? $galeri->is_active : true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktif</label>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
