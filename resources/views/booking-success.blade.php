@extends('app')

@section('title', 'Status Reservasi | LabInvent Podcast')

@section('content')
    @php
        $statusDetails = match ($booking->status) {
            'confirmed' => [
                'label' => 'Disetujui',
                'eyebrow' => 'RESERVASI DISETUJUI',
                'title' => 'Jadwal studio kamu sudah dikonfirmasi',
                'message' => 'Pengelola telah menyetujui reservasi ini. Gunakan nomor booking berikut saat menghubungi pengelola atau datang ke studio.',
                'icon' => '✓',
            ],
            'cancelled', 'canceled' => [
                'label' => 'Ditolak',
                'eyebrow' => 'RESERVASI TIDAK DISETUJUI',
                'title' => 'Reservasi belum dapat digunakan',
                'message' => 'Pengelola menolak booking ini, sehingga studio tidak dapat digunakan pada jadwal tersebut. Hubungi pengelola untuk informasi lebih lanjut atau ajukan jadwal lain.',
                'icon' => '!',
            ],
            default => [
                'label' => 'Menunggu konfirmasi',
                'eyebrow' => 'PERMINTAAN RESERVASI TERKIRIM',
                'title' => 'Booking berhasil diajukan',
                'message' => 'Permintaan booking sudah tersimpan dan sedang menunggu peninjauan pengelola. Reservasi baru dianggap disetujui setelah statusnya berubah menjadi Disetujui.',
                'icon' => '✓',
            ],
        };
    @endphp

    <section class="booking-page">
        <div class="booking-success-card">
            <div class="booking-success-icon" aria-hidden="true">{{ $statusDetails['icon'] }}</div>
            <span class="eyebrow">{{ $statusDetails['eyebrow'] }}</span>
            <h1>{{ $statusDetails['title'] }}</h1>
            <p class="subheading">{{ $statusDetails['message'] }}</p>

            <div class="booking-success-status">
                <x-status-badge :status="$booking->status" />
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

            @if ($booking->attachments->isNotEmpty())
                <div class="booking-success-purpose booking-attachments-list"><span>Lampiran referensi</span><ul>
                    @foreach ($booking->attachments as $attachment)
                        <li><a href="{{ route('booking-attachments.download', $attachment) }}">{{ $attachment->original_name }}</a></li>
                    @endforeach
                </ul></div>
            @endif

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
