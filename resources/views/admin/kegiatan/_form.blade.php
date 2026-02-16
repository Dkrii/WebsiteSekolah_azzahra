            @csrf
@if (isset($kegiatan))
    @method('PUT')
@endif

<div class="mb-3">
    <label class="form-label">Judul Agenda</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $kegiatan->title ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Agenda</label>
        <input type="date" name="event_date" class="form-control"
            value="{{ old('event_date', isset($kegiatan) && $kegiatan->event_date ? $kegiatan->event_date->format('Y-m-d') : '') }}"
            required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $kegiatan->location ?? '') }}"
            placeholder="Contoh: Aula TK Az-Zahra">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Foto Agenda (Opsional)</label>
    <input type="file" name="photo_image" class="form-control" accept="image/*">
    <div class="form-text">Unggah gambar format JPG, PNG, atau WEBP (maksimal 2MB).</div>

    @if (isset($kegiatan) && $kegiatan->photo_url)
        @php
            $photoUrl = \App\Support\MediaUrl::resolve($kegiatan->photo_url);
        @endphp
        <div class="mt-2">
            <img src="{{ $photoUrl }}" alt="{{ $kegiatan->title }}" class="img-fluid rounded" style="max-height: 160px;">
        </div>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
            <label class="form-check-label" for="remove_photo">Hapus foto agenda saat ini</label>
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Agenda</label>
    <textarea name="description" class="form-control" rows="5"
        placeholder="Deskripsi singkat agenda">{{ old('description', $kegiatan->description ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
