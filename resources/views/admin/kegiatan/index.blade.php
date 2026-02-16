@extends('admin.layouts.app')

@section('title', 'Agenda Program')
@section('page_title', 'Manajemen Agenda Program')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="card-title mb-0">Daftar Agenda Program</h3>
            <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary btn-sm">Tambah Agenda</a>
        </div>
        <div class="card-header border-top">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="scope" class="form-select">
                        <option value="upcoming" {{ $scope === 'upcoming' ? 'selected' : '' }}>Agenda Mendatang</option>
                        <option value="all" {{ $scope === 'all' ? 'selected' : '' }}>Semua Agenda</option>
                        <option value="past" {{ $scope === 'past' ? 'selected' : '' }}>Agenda Lampau</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary btn-sm">Terapkan</button>
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="96">Foto</th>
                        <th>Tanggal</th>
                        <th>Judul Agenda</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendas as $agenda)
                        <tr>
                            <td>
                                @php
                                    $photoUrl = \App\Support\MediaUrl::resolve($agenda->photo_url);
                                @endphp
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $agenda->title }}"
                                        class="rounded border" style="width:72px;height:52px;object-fit:cover;">
                                @else
                                    <div class="rounded border bg-light text-muted d-flex align-items-center justify-content-center"
                                        style="width:72px;height:52px;font-size:.72rem;">
                                        No Img
                                    </div>
                                @endif
                            </td>
                            <td>{{ $agenda->event_date ? $agenda->event_date->format('d M Y') : '-' }}</td>
                            <td class="fw-semibold">{{ $agenda->title }}</td>
                            <td>{{ $agenda->location ?: '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit(strip_tags($agenda->description), 80) ?: '-' }}</td>
                            <td>
                                <a href="{{ route('admin.kegiatan.edit', $agenda) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.kegiatan.destroy', $agenda) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus agenda ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada agenda program.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $agendas->withQueryString()->links() }}
        </div>
    </div>
@endsection
