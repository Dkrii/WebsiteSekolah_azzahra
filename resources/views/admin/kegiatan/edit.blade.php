@extends('admin.layouts.app')

@section('title', 'Edit Agenda Program')
@section('page_title', 'Edit Agenda Program')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.kegiatan.update', $kegiatan) }}" method="POST" enctype="multipart/form-data">
                @include('admin.kegiatan._form')
            </form>
        </div>
    </div>
@endsection
