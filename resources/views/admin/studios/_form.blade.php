<div class="resource-form-grid">
    <label>Nama studio<input type="text" name="name" value="{{ old('name', $studio->name ?? '') }}" maxlength="120" required></label>
    <label>Subjudul<input type="text" name="subtitle" value="{{ old('subtitle', $studio->subtitle ?? '') }}" maxlength="120"></label>
    <label class="resource-field-full">Deskripsi<textarea name="description" rows="3" maxlength="1000">{{ old('description', $studio->description ?? '') }}</textarea></label>
    <label>Kapasitas peserta<input type="number" name="capacity" value="{{ old('capacity', $studio->capacity ?? 2) }}" min="1" max="100" required></label>
    <label>Harga per jam (Rp)<input type="number" name="price_per_hour" value="{{ old('price_per_hour', $studio->price_per_hour ?? 0) }}" min="0" step="1000" required></label>
    <label class="resource-field-full">Fasilitas, pisahkan dengan koma<input type="text" name="features" value="{{ old('features', $studio->features ?? '') }}" maxlength="1000" placeholder="Mikrofon, kamera, lampu"></label>
    <label>Warna aksen<input type="text" name="color" value="{{ old('color', $studio->color ?? '#dbeafe') }}" maxlength="20"></label>
    <label class="resource-file-field">Gambar studio @if (! isset($studio))<span class="optional">(wajib)</span>@else<span class="optional">(opsional)</span>@endif<input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! isset($studio))><small class="upload-hint">JPG, PNG, atau WebP, maksimal 5 MB.</small></label>
    @if (isset($studio))
        <div class="resource-image-preview"><span>Gambar saat ini</span><img src="{{ $studio->image_url }}" alt="Gambar {{ $studio->name }}"></div>
    @endif
    <div class="resource-active-field"><span>Status katalog</span><input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $studio->is_active ?? true))> Tampilkan di halaman publik dan formulir booking</label></div>
</div>
