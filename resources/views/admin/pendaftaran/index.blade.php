@extends('admin.layouts.app')

@section('title', 'Pendaftaran')
@section('page_title', 'Manajemen Pendaftaran')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <form method="GET" class="row g-2 align-items-center flex-grow-1">
                <div class="col-md-4 col-lg-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'reviewed' => 'Ditinjau',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                            ];
                        @endphp
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">Filter</button>
                </div>
            </form>
            @can('ppdb.export')
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.pendaftaran.export', ['status' => $status, 'format' => 'csv']) }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-file-csv me-1"></i> Export CSV
                    </a>
                    <a href="{{ route('admin.pendaftaran.export', ['status' => $status, 'format' => 'docx']) }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-file-word me-1"></i> Export DOCX
                    </a>
                </div>
            @endcan
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Nama Anak</th>
                    <th>Ayah</th>
                    <th>Ibu</th>
                    <th>Kontak Orang Tua</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $row)
                    <tr>
                        <td>{{ $row->child_name }}</td>
                        <td>{{ $row->orangTua->father_name ?? '-' }}</td>
                        <td>{{ $row->orangTua->mother_name ?? '-' }}</td>
                        <td>
                            <div class="small">
                                <div><strong>Utama:</strong> {{ $row->orangTua->phone ?? '-' }}</div>
                                <div><strong>Ayah:</strong> {{ $row->orangTua->father_phone ?? '-' }}</div>
                                <div><strong>Ibu:</strong> {{ $row->orangTua->mother_phone ?? '-' }}</div>
                            </div>
                        </td>
                        <td><span class="badge text-bg-secondary">{{ $statusLabels[$row->status] ?? ucfirst($row->status) }}</span></td>
                        <td>
                            <a href="{{ route('admin.pendaftaran.show', $row->id) }}" class="btn btn-info btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada data pendaftaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $registrations->withQueryString()->links() }}
    </div>
</div>
@endsection
