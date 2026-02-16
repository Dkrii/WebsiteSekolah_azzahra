@extends('admin.layouts.app')

@section('title', 'Galeri')
@section('page_title', 'Manajemen Galeri')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Album</h3>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">Tambah Album</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="96">Sampul</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Foto</th>
                    <th>Video</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($albums as $album)
                    <tr>
                        <td>
                            @php
                                $coverUrl = \App\Support\MediaUrl::resolve($album->cover_url);
                            @endphp
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $album->title }}"
                                    class="rounded border" style="width:72px;height:52px;object-fit:cover;">
                            @else
                                <div class="rounded border bg-light text-muted d-flex align-items-center justify-content-center"
                                    style="width:72px;height:52px;font-size:.72rem;">
                                    No Img
                                </div>
                            @endif
                        </td>
                        <td>{{ $album->title }}</td>
                        <td>{{ $album->category ?: '-' }}</td>
                        <td>{{ $album->event_date ? $album->event_date->format('d M Y') : '-' }}</td>
                        <td>{{ $album->photos_count }}</td>
                        <td>{{ $album->videos_count }}</td>
                        <td>
                            <span class="badge {{ $album->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $album->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.galeri.edit', $album) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.galeri.destroy', $album) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus album ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Belum ada album.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $albums->links() }}
    </div>
</div>
@endsection
