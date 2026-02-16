@extends('admin.layouts.app')

@section('title', 'Tambah Berita')
@section('page_title', 'Tambah Berita')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.berita._form')
        </form>
    </div>
</div>
@endsection
