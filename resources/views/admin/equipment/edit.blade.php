@extends('app')

@section('title', 'Ubah Peralatan | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">INVENTARIS KAMPUS</span><h1>Ubah peralatan</h1><p class="subheading">Perbarui data {{ $equipment->name }}.</p></div><a class="btn btn-light" href="{{ route('admin.equipment.index') }}">Kembali</a></div>
        @include('partials.flash-messages')
        <form class="panel resource-form-panel" action="{{ route('admin.equipment.update', $equipment) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.equipment._form')
            <div class="form-actions"><a class="btn btn-light" href="{{ route('admin.equipment.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
        </form>
    </section>
@endsection
