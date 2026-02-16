@extends('admin.layouts.app')

@section('title', 'Berita')
@section('page_title', 'Manajemen Berita')

@section('content')
@php
    $categoryLabels = \App\Models\Berita::categoryLabels();
@endphp
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Berita</h3>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm">Tambah Berita</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="96">Thumbnail</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Publikasi</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                    <tr>
                        <td>
                            @php
                                $thumbnailUrl = \App\Support\MediaUrl::resolve($article->thumbnail_url);
                            @endphp
                            @if ($thumbnailUrl)
                                <img src="{{ $thumbnailUrl }}" alt="{{ $article->title }}"
                                    class="rounded border" style="width:72px;height:52px;object-fit:cover;">
                            @else
                                <div class="rounded border bg-light text-muted d-flex align-items-center justify-content-center"
                                    style="width:72px;height:52px;font-size:.72rem;">
                                    No Img
                                </div>
                            @endif
                        </td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $categoryLabels[$article->category] ?? ucfirst($article->category) }}</td>
                        <td>{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</td>
                        <td>
                            <span class="badge {{ $article->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $article->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.berita.edit', $article) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $article) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus berita ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $articles->links() }}
    </div>
</div>
@endsection
