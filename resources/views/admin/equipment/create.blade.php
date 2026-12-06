@extends('app')

@section('title', 'Tambah Peralatan | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">INVENTARIS KAMPUS</span><h1>Tambah peralatan</h1><p class="subheading">Tambahkan item yang akan tersedia di katalog dan formulir booking.</p></div><a class="btn btn-light" href="{{ route('admin.equipment.index') }}">Kembali</a></div>
        @include('partials.flash-messages')
        <form class="panel resource-form-panel" action="{{ route('admin.equipment.store') }}" method="POST">
            @csrf
            @include('admin.equipment._form')
            <div class="form-actions"><a class="btn btn-light" href="{{ route('admin.equipment.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan peralatan</button></div>
        </form>
    </section>
@endsection
