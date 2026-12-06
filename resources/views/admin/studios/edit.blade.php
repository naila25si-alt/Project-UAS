@extends('app')

@section('title', 'Ubah Studio | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">KATALOG PUBLIK</span><h1>Ubah studio</h1><p class="subheading">Perbarui informasi {{ $studio->name }} yang terlihat pengguna.</p></div><a class="btn btn-light" href="{{ route('admin.studios.index') }}">Kembali</a></div>
        @include('partials.flash-messages')
        <form class="panel resource-form-panel" action="{{ route('admin.studios.update', $studio) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.studios._form')
            <div class="form-actions"><a class="btn btn-light" href="{{ route('admin.studios.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
        </form>
    </section>
@endsection
