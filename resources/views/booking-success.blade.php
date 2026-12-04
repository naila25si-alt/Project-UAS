@extends('app')

@section('title', 'Booking Berhasil | LabInvent Podcast')

@section('content')
    <section class="booking-page">
        <div class="booking-success-card">
            <div class="booking-success-icon" aria-hidden="true">✓</div>
            <span class="eyebrow">RESERVASI TERSIMPAN</span>
            <h1>Booking berhasil dibuat</h1>
            <p class="subheading">Booking kamu sudah tercatat. Pengelola akan meninjau jadwal dan mengonfirmasikannya.</p>

            <div class="booking-success-status">
                <span class="dashboard-status status-pending">Menunggu konfirmasi</span>
                <strong>#BK-{{ str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <section class="booking-success-details" aria-label="Ringkasan booking">
                <div><span>Studio</span><strong>{{ $booking->studio?->name ?? 'Studio dihapus' }}</strong></div>
                <div><span>Tanggal</span><strong>{{ $booking->start_date->translatedFormat('d F Y') }}{{ $booking->end_date->isSameDay($booking->start_date) ? '' : ' – '.$booking->end_date->translatedFormat('d F Y') }}</strong></div>
                <div><span>Waktu</span><strong>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</strong></div>
                <div><span>Jumlah peserta</span><strong>{{ $booking->participants }} orang</strong></div>
                <div><span>Peralatan</span><strong>{{ $booking->equipment->pluck('name')->join(', ') ?: 'Tanpa peralatan tambahan' }}</strong></div>
                <div class="booking-success-total"><span>Estimasi biaya</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
            </section>

            @if ($booking->purpose)
                <div class="booking-success-purpose"><span>Keperluan sesi</span><p>{{ $booking->purpose }}</p></div>
            @endif

            <div class="form-actions booking-success-actions">
                <a class="btn btn-light" href="{{ route('booking.index') }}">Buat booking lagi</a>
                <a class="btn btn-primary" href="{{ route('booking.history') }}">Lihat riwayat booking <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <p class="page-footer">Simpan nomor booking ini untuk referensi saat menghubungi pengelola.</p>
    </section>
@endsection
