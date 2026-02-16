@extends('admin.layouts.app')

@section('title', 'Tambah Agenda Program')
@section('page_title', 'Tambah Agenda Program')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                @include('admin.kegiatan._form')
            </form>
        </div>
    </div>
@endsection
