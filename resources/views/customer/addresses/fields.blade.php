<label for="label">Nama alamat</label><input id="label" name="label" value="{{ old('label', $address?->label) }}" required maxlength="100">
<label for="full_address">Alamat lengkap</label><input id="full_address" name="full_address" value="{{ old('full_address', $address?->full_address) }}" required maxlength="5000" autocomplete="street-address">
<p>Koordinat lokasi opsional. Isi keduanya jika tersedia.</p>
<label for="latitude">Lintang</label><input id="latitude" type="number" step="any" min="-90" max="90" name="latitude" value="{{ old('latitude', $address?->latitude) }}">
<label for="longitude">Bujur</label><input id="longitude" type="number" step="any" min="-180" max="180" name="longitude" value="{{ old('longitude', $address?->longitude) }}">
