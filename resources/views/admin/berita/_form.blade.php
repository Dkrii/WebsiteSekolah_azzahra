@csrf
@if(isset($berita))
    @method('PUT')
@endif

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $berita->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    @php
        $selectedCategory = old('category', $berita->category ?? 'pengumuman');
        $categories = \App\Models\Berita::categoryLabels();
    @endphp
    <select name="category" class="form-select" required>
        @foreach ($categories as $value => $label)
            <option value="{{ $value }}" @selected($selectedCategory === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Thumbnail Berita</label>
    <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
    <div class="form-text">Unggah gambar format JPG, PNG, atau WEBP (maksimal 2MB).</div>

    @if(isset($berita) && $berita->thumbnail_url)
        @php
            $thumbnailUrl = \App\Support\MediaUrl::resolve($berita->thumbnail_url);
        @endphp
        <div class="mt-2">
            <img src="{{ $thumbnailUrl }}" alt="{{ $berita->title }}" class="img-fluid rounded" style="max-height: 160px;">
        </div>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="remove_thumbnail">
            <label class="form-check-label" for="remove_thumbnail">Hapus thumbnail saat ini</label>
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Publikasi</label>
    <input type="date" name="published_at" class="form-control" value="{{ old('published_at', isset($berita) && $berita->published_at ? $berita->published_at->format('Y-m-d') : '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Konten</label>
    <textarea name="content" class="form-control" rows="8" required>{{ old('content', $berita->content ?? '') }}</textarea>
</div>

<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
        {{ old('is_featured', $berita->is_featured ?? false) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_featured">Jadikan unggulan</label>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
        {{ old('is_active', isset($berita) ? $berita->is_active : true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktif</label>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Kembali</a>
