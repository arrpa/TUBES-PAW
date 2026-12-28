<form action="{{ $murid->exists ? route('murid.update', $murid) : route('murid.store') }}" method="POST" class="form-card">
    @csrf
    @if ($murid->exists)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field field-full">
            <label for="nama">Nama murid</label>
            <input id="nama" name="nama" type="text" class="ctrl" value="{{ old('nama', $murid->nama) }}" maxlength="255" required>
        </div>

        <div class="field">
            <label for="jenjang">Jenjang</label>
            <select id="jenjang" name="jenjang" class="ctrl" required>
                <option value="">Pilih jenjang</option>
                @foreach ($jenjangOptions as $key => $label)
                    <option value="{{ $key }}" @selected(old('jenjang', $murid->jenjang) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="user_id">Akun murid (opsional)</label>
            <select id="user_id" name="user_id" class="ctrl">
                <option value="">Tidak ditautkan ke akun</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id', $murid->user_id) === (string) $user->id)>
                        {{ $user->name }} ({{ $user->username }})
                    </option>
                @endforeach
            </select>
            <small class="field-help">Status pembayaran ditampilkan dari akun yang ditautkan.</small>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ $murid->exists ? route('murid.show', $murid) : route('murid.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $murid->exists ? 'Simpan perubahan' : 'Tambah murid' }}</button>
    </div>
</form>
