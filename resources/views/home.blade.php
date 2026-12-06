@extends('app')

@section('title', 'Studio Podcast Kampus | LabInvent Podcast')

@section('content')
    <section class="public-home-page">
        <div class="public-home-hero">
            <div class="public-home-copy">
                <span class="eyebrow">LABORATORIUM INFORMATIKA</span>
                <h1>Ruang untuk<br>cerita yang <em>terdengar.</em></h1>
                <p>Temukan studio podcast kampus, pilih jadwal, dan siapkan perlengkapan untuk sesi produksimu.</p>
                <div class="public-home-actions">
                    <a class="btn btn-primary" href="{{ auth()->user()?->role === 'admin' ? route('admin.studios.index') : (auth()->check() ? route('booking.index') : route('register')) }}">{{ auth()->user()?->role === 'admin' ? 'Kelola studio' : (auth()->check() ? 'Mulai booking' : 'Buat akun dan booking') }} <span aria-hidden="true">→</span></a>
                    <a class="btn btn-light" href="{{ route('studios.index') }}">Lihat semua studio</a>
                </div>
            </div>
            <img src="{{ asset('images/studio-cozy.jpg') }}" alt="Foto studio podcast kampus" loading="lazy">
        </div>

        <div class="public-home-stats" aria-label="Ringkasan fasilitas">
            <div><strong>{{ $studios->count() }}</strong><span>Studio aktif</span></div>
            <div><strong>{{ $equipmentCount }}</strong><span>Jenis peralatan</span></div>
            <div><strong>Admin</strong><span>Mengonfirmasi reservasi</span></div>
        </div>

        <div class="facility-section-heading"><div><span class="section-overline">PILIH RUANG PRODUKSI</span><h2>Studio pilihan</h2></div><a class="text-link" href="{{ route('studios.index') }}">Jelajahi semua studio <span aria-hidden="true">→</span></a></div>
        <div class="facility-grid public-home-studios">
            @forelse ($studios as $studio)
                <article class="facility-card">
                    <div class="facility-image-wrap"><img src="{{ $studio->image_url }}" class="facility-image" alt="Studio {{ $studio->name }}" loading="lazy"><span class="facility-tag">{{ $studio->capacity }} PESERTA</span></div>
                    <div class="card-content"><div class="card-heading"><div><h3>{{ $studio->name }}</h3><span>{{ $studio->subtitle }}</span></div><span class="availability-dot" title="Aktif"></span></div><p>{{ $studio->description }}</p><div class="card-footer"><span class="price-label">Mulai dari<strong>Rp {{ number_format($studio->price_per_hour, 0, ',', '.') }}<small>/jam</small></strong></span><a href="{{ auth()->user()?->role === 'admin' ? route('admin.studios.index') : (auth()->check() ? route('booking.index') : route('register')) }}" class="book-button">{{ auth()->user()?->role === 'admin' ? 'Kelola studio' : 'Pilih studio' }} <span aria-hidden="true">→</span></a></div></div>
                </article>
            @empty
                <div class="empty-state"><strong>Studio belum tersedia.</strong><span>Silakan cek kembali beberapa saat lagi.</span></div>
            @endforelse
        </div>

        <section class="public-home-how">
            <div><span class="section-overline">PROSES RESERVASI</span><h2>Dari ide ke sesi rekaman.</h2><p>Pilih studio dan waktu yang tersedia, kirim permintaan booking, lalu pantau persetujuan pengelola dari dashboard kamu.</p></div>
            <a href="{{ route('equipment.index') }}" class="text-link">Lihat inventaris peralatan <span aria-hidden="true">→</span></a>
        </section>
        <p class="page-footer">© {{ date('Y') }} LabInvent Podcast · Studio podcast kampus</p>
    </section>
@endsection
