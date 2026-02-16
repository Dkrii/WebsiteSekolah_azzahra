@extends('admin.layouts.app')

@section('title', 'Edit Album')
@section('page_title', 'Edit Album Galeri')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
            @include('admin.galeri._form')
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Foto Dalam Album</h3>
    </div>
    <div class="card-body">
        @if($galeri->photos->isEmpty())
            <p class="mb-0">Belum ada foto di album ini.</p>
        @else
            <div class="row g-3">
                @foreach($galeri->photos as $photo)
                    <div class="col-md-3 col-6">
                        <div class="border rounded p-2 h-100">
                            @php
                                $photoUrl = \App\Support\MediaUrl::resolve($photo->photo_url);
                            @endphp
                            <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?: $galeri->title }}" class="img-fluid rounded">
                            <div class="small mt-2 text-muted">{{ $photo->caption ?: '-' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Video Dalam Album</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.galeri.videos.store', $galeri) }}" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-6">
                <label class="form-label">URL Video</label>
                <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Judul (opsional)</label>
                <input type="text" name="title" class="form-control" placeholder="Judul video">
            </div>
            <div class="col-md-2">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="0">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active_video" value="1" checked>
                    <label class="form-check-label" for="is_active_video">Aktif</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm">Tambah Video</button>
            </div>
        </form>

        @if($galeri->videos->isEmpty())
            <p class="mb-0">Belum ada video di album ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Platform</th>
                            <th>URL</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galeri->videos as $video)
                            @php
                                $platform = ucfirst(\App\Support\VideoUrl::detectPlatform($video->video_url));
                            @endphp
                            <tr>
                                <td>{{ $video->title ?: '-' }}</td>
                                <td>{{ $platform }}</td>
                                <td>
                                    <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer">
                                        {{ \Illuminate\Support\Str::limit($video->video_url, 60) }}
                                    </a>
                                </td>
                                <td>{{ $video->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $video->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $video->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.galeri.videos.destroy', [$galeri, $video]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Hapus video ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
