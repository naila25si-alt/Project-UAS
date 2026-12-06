@extends('app')

@section('title', 'Kelola Peralatan | LabInvent Podcast')

@section('content')
    <section class="admin-resource-page">
        <div class="page-heading"><div><span class="eyebrow">ADMINISTRASI KATALOG</span><h1>Kelola peralatan</h1><p class="subheading">Perbarui stok dan status agar katalog publik selalu akurat.</p></div><a class="btn btn-primary" href="{{ route('admin.equipment.create') }}">+ Tambah peralatan</a></div>
        @include('partials.flash-messages')
        <section class="panel resource-table-panel">
            <div class="dashboard-table-wrap"><table class="history-table resource-table"><thead><tr><th>Peralatan</th><th>Stok</th><th>Booking</th><th>Status publik</th><th>Aksi</th></tr></thead><tbody>
                @forelse ($equipment as $item)
                    <tr data-search-item>
                        <td><strong>{{ $item->name }}</strong><small class="muted-cell">{{ $item->description }}</small></td>
                        <td>{{ $item->stock }} unit</td>
                        <td>{{ $item->bookings_count }}</td>
                        <td><span class="resource-state {{ $item->is_active ? 'is-active' : 'is-inactive' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td><div class="resource-actions"><a class="resource-edit-link" href="{{ route('admin.equipment.edit', $item) }}">Ubah</a><form action="{{ route('admin.equipment.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data peralatan ini?')">@csrf @method('DELETE')<button class="resource-delete-button" type="submit" @disabled($item->bookings_count > 0)>Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="dashboard-empty">Belum ada data peralatan.</td></tr>
                @endforelse
            </tbody></table></div>
            <div class="pagination-wrap">{{ $equipment->links() }}</div>
        </section>
    </section>
@endsection
