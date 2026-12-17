<label for="name">Nama paket</label><input id="name" name="name" required maxlength="255" value="{{ old('name', $package?->name) }}">
<label for="description">Deskripsi</label><input id="description" name="description" required maxlength="5000" value="{{ old('description', $package?->description) }}">
<label for="price_per_portion">Harga per porsi (Rp)</label><input id="price_per_portion" name="price_per_portion" type="number" min="1" step="1" required value="{{ old('price_per_portion', $package?->price_per_portion) }}">
<input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" @checked(old('active', $package?->active ?? true))> Paket aktif</label>
