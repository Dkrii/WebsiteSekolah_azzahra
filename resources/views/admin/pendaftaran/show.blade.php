@extends('admin.layouts.app')

@section('title', 'Detail Pendaftaran')
@section('page_title', 'Detail Pendaftaran')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'reviewed' => 'Ditinjau',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];
@endphp
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">Data Anak</h3></div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr><th width="220">Nama Anak</th><td>{{ $registration->child_name }}</td></tr>
                    <tr><th>Tempat, Tanggal Lahir</th><td>{{ $registration->birth_place ?: '-' }}, {{ $registration->birth_date ? $registration->birth_date->format('d M Y') : '-' }}</td></tr>
                    <tr><th>Jenis Kelamin</th><td>{{ $registration->gender ?: '-' }}</td></tr>
                    <tr><th>Alamat</th><td>{{ $registration->address ?: '-' }}</td></tr>
                    <tr><th>Tahun Ajaran</th><td>{{ $registration->academic_year ?: '-' }}</td></tr>
                    <tr>
                        <th>Foto Anak</th>
                        <td>
                            @php
                                $photoUrl = \App\Support\MediaUrl::resolve($registration->photo_url);
                            @endphp
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $registration->child_name }}"
                                    class="img-fluid rounded border" style="max-height: 170px;">
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr><th>Status</th><td><span class="badge text-bg-secondary">{{ $statusLabels[$registration->status] ?? ucfirst($registration->status) }}</span></td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">Data Orang Tua</h3></div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr><th width="220">Nama Ayah</th><td>{{ $registration->orangTua->father_name ?? '-' }}</td></tr>
                    <tr><th>Nama Ibu</th><td>{{ $registration->orangTua->mother_name ?? '-' }}</td></tr>
                    <tr><th>No. HP Utama</th><td>{{ $registration->orangTua->phone ?? '-' }}</td></tr>
                    <tr><th>No. HP Ayah</th><td>{{ $registration->orangTua->father_phone ?? '-' }}</td></tr>
                    <tr><th>No. HP Ibu</th><td>{{ $registration->orangTua->mother_phone ?? '-' }}</td></tr>
                    <tr><th>Email</th><td>{{ $registration->orangTua->email ?? '-' }}</td></tr>
                    <tr><th>Alamat</th><td>{{ $registration->orangTua->address ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">Update Status</h3></div>
            <div class="card-body">
                @can('ppdb.update-status')
                    <form method="POST" action="{{ route('admin.pendaftaran.updateStatus', $registration->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                @foreach($statusLabels as $value => $label)
                                    <option value="{{ $value }}" {{ $registration->status === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                    </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki izin untuk mengubah status pendaftaran.</p>
                @endcan
            </div>
        </div>

        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-secondary w-100">Kembali</a>
    </div>
</div>
@endsection
