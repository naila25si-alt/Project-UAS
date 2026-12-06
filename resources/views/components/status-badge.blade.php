@props(['status'])

@php
    $statusLabel = match ($status) {
        'pending' => 'Menunggu konfirmasi',
        'confirmed' => 'Disetujui',
        'cancelled', 'canceled' => 'Ditolak',
        default => ucfirst($status),
    };
@endphp

<span {{ $attributes->merge(['class' => 'dashboard-status status-'.strtolower($status)]) }}>{{ $statusLabel }}</span>
