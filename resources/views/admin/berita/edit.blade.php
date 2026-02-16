@extends('admin.layouts.app')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
            @include('admin.berita._form')
        </form>
    </div>
</div>
@endsection
