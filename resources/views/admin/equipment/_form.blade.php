<div class="resource-form-grid">
    <label>Nama peralatan<input type="text" name="name" value="{{ old('name', $equipment->name ?? '') }}" maxlength="120" required></label>
    <label>Jumlah stok<input type="number" name="stock" value="{{ old('stock', $equipment->stock ?? 1) }}" min="0" max="10000" required></label>
    <label class="resource-field-full">Deskripsi<textarea name="description" rows="4" maxlength="1000">{{ old('description', $equipment->description ?? '') }}</textarea></label>
    <div class="resource-active-field"><span>Status katalog</span><input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $equipment->is_active ?? true))> Tampilkan di halaman publik dan formulir booking</label></div>
</div>
