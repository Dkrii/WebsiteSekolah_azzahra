@extends('admin.layouts.app')

@section('title', 'Tambah Album')
@section('page_title', 'Tambah Album Galeri')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.galeri._form')
        </form>
    </div>
</div>
@endsection
