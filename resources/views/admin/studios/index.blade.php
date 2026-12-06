@extends('app')

@section('title', 'Kelola Studio | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">ADMINISTRASI KATALOG</span><h1>Kelola studio</h1><p class="subheading">Data yang diubah di sini langsung digunakan halaman publik dan booking.</p></div><a class="btn btn-primary" href="{{ route('admin.studios.create') }}">+ Tambah studio</a></div>
        @include('partials.flash-messages')
        <section class="panel resource-table-panel">
            <div class="dashboard-table-wrap"><table class="history-table resource-table"><thead><tr><th>Studio</th><th>Kapasitas</th><th>Harga/jam</th><th>Booking</th><th>Status publik</th><th>Aksi</th></tr></thead><tbody>
                @forelse ($studios as $studio)
                    <tr data-search-item>
                        <td><div class="resource-title-cell"><img src="{{ $studio->image_url }}" alt=""><span><strong>{{ $studio->name }}</strong><small class="muted-cell">{{ $studio->subtitle }}</small></span></div></td>
                        <td>{{ $studio->capacity }} orang</td>
                        <td>Rp {{ number_format($studio->price_per_hour, 0, ',', '.') }}</td>
                        <td>{{ $studio->bookings_count }}</td>
                        <td><span class="resource-state {{ $studio->is_active ? 'is-active' : 'is-inactive' }}">{{ $studio->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td><div class="resource-actions"><a class="resource-edit-link" href="{{ route('admin.studios.edit', $studio) }}">Ubah</a><form action="{{ route('admin.studios.destroy', $studio) }}" method="POST" onsubmit="return confirm('Hapus data studio ini?')">@csrf @method('DELETE')<button class="resource-delete-button" type="submit" @disabled($studio->bookings_count > 0)>Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="dashboard-empty">Belum ada data studio.</td></tr>
                @endforelse
            </tbody></table></div>
            <div class="pagination-wrap">{{ $studios->links() }}</div>
        </section>
    </section>
@endsection
