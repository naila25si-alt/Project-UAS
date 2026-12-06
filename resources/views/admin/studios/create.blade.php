@extends('app')

@section('title', 'Tambah Studio | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">KATALOG PUBLIK</span><h1>Tambah studio</h1><p class="subheading">Studio aktif akan tampil di halaman publik dan pilihan booking.</p></div><a class="btn btn-light" href="{{ route('admin.studios.index') }}">Kembali</a></div>
        @include('partials.flash-messages')
        <form class="panel resource-form-panel" action="{{ route('admin.studios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.studios._form')
            <div class="form-actions"><a class="btn btn-light" href="{{ route('admin.studios.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan studio</button></div>
        </form>
    </section>
@endsection
