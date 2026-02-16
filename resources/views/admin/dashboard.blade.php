@extends('admin.layouts.app')

@section('title', 'Dasbor')
@section('page_title', 'Dasbor Admin')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'reviewed' => 'Ditinjau',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    $statusClasses = [
        'pending' => 'text-bg-warning',
        'reviewed' => 'text-bg-primary',
        'accepted' => 'text-bg-success',
        'rejected' => 'text-bg-danger',
    ];

    $canViewPpdb = auth()->user()?->can('ppdb.view') ?? false;
    $metricColClass = $canViewPpdb ? 'col-lg-3 col-md-6' : 'col-lg-4 col-md-6';
@endphp

@if (! $storageReady)
    <div class="alert alert-warning">
        Folder `public/storage` belum terhubung. Jalankan perintah <code>php artisan storage:link</code> agar gambar upload tampil di panel admin.
    </div>
@endif

<div class="row g-3 mb-4">
    @if ($canViewPpdb)
        <div class="{{ $metricColClass }}">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Pendaftaran</div>
                            <div class="display-6 fw-bold mb-0">{{ $stats['total_pendaftaran'] }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-primary p-3"><i class="fas fa-user-graduate"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="{{ $metricColClass }}">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Menunggu Review</div>
                            <div class="display-6 fw-bold mb-0">{{ $stats['pending_pendaftaran'] }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-warning p-3"><i class="fas fa-clock"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="{{ $metricColClass }}">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Sudah Diterima</div>
                            <div class="display-6 fw-bold mb-0">{{ $stats['accepted_pendaftaran'] }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-success p-3"><i class="fas fa-circle-check"></i></span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="{{ $metricColClass }}">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Berita</div>
                            <div class="display-6 fw-bold mb-0">{{ $stats['total_berita'] }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-primary p-3"><i class="fas fa-newspaper"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="{{ $metricColClass }}">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Album</div>
                            <div class="display-6 fw-bold mb-0">{{ $stats['total_album'] }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-secondary p-3"><i class="fas fa-images"></i></span>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="{{ $metricColClass }}">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pesan Belum Dibaca</div>
                        <div class="display-6 fw-bold mb-0">{{ $stats['unread_messages'] }}</div>
                    </div>
                    <span class="badge rounded-pill text-bg-info p-3"><i class="fas fa-envelope-open-text"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    @if ($canViewPpdb)
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Pendaftaran Terbaru</h3>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Nama Anak</th>
                                <th>Orang Tua</th>
                                <th>Tahun Ajaran</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRegistrations as $row)
                                <tr>
                                    <td>{{ $row->child_name }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $row->orangTua->father_name ?? '-' }}</div>
                                        <div class="small text-muted">{{ $row->orangTua->phone ?? '-' }}</div>
                                    </td>
                                    <td>{{ $row->academic_year ?: '-' }}</td>
                                    <td>
                                        <span class="badge {{ $statusClasses[$row->status] ?? 'text-bg-secondary' }}">
                                            {{ $statusLabels[$row->status] ?? ucfirst($row->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.pendaftaran.show', $row->id) }}" class="btn btn-sm btn-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Belum ada data pendaftaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
    <div class="{{ $canViewPpdb ? 'col-lg-4' : 'col-lg-12' }}">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Ringkasan Konten</h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span>Total Berita</span>
                    <strong>{{ $stats['total_berita'] }}</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span>Total Album</span>
                    <strong>{{ $stats['total_album'] }}</strong>
                </div>
                @if ($canViewPpdb)
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Ditinjau</span>
                        <strong>{{ $stats['reviewed_pendaftaran'] }}</strong>
                    </div>
                @endif
                <div class="d-flex justify-content-between">
                    <span>Belum Dibaca</span>
                    <strong>{{ $stats['unread_messages'] }}</strong>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Aksi Cepat</h3>
            </div>
            <div class="card-body d-grid gap-2">
                @can('manage-content')
                    <a href="{{ route('admin.berita.create') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="fas fa-newspaper me-2"></i>Tambah Berita
                    </a>
                    <a href="{{ route('admin.galeri.create') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="fas fa-images me-2"></i>Tambah Album Galeri
                    </a>
                    <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="fas fa-calendar-plus me-2"></i>Tambah Agenda Program
                    </a>
                @endcan
                @can('ppdb.view')
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="fas fa-file-export me-2"></i>Kelola Pendaftaran
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Agenda Mendatang</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($upcomingAgendas as $agenda)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">{{ $agenda->title }}</div>
                                <div class="small text-muted">{{ $agenda->location ?: 'Lokasi belum diisi' }}</div>
                            </div>
                            <span class="badge text-bg-light border">{{ optional($agenda->event_date)->format('d M Y') }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">Belum ada agenda mendatang.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Pesan Kontak Terbaru</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentMessages as $msg)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $msg->name }}</strong>
                                <span class="badge {{ $msg->is_read ? 'text-bg-secondary' : 'text-bg-warning' }}">
                                    {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                                </span>
                            </div>
                            <div class="small text-muted mb-1">{{ $msg->subject ?: 'Tanpa subjek' }}</div>
                            <div class="small">{{ \Illuminate\Support\Str::limit($msg->message, 95) }}</div>
                            @if (! $msg->is_read)
                                <form method="POST" action="{{ route('admin.messages.read', $msg->id) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Tandai Dibaca</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">Belum ada pesan masuk.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
