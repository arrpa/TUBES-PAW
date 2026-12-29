@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <header class="page-head">
            <div>
                <span class="eyebrow">Pemilik</span>
                <h1>Data Pengguna</h1>
                <p>Kelola akun pemilik, guru, murid, jenjang, serta status pembayaran Bimbel Haliza.</p>
            </div>
        </header>

        @if (session('success'))
            <div class="flash" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert" role="alert">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <details class="details-panel" @if ($errors->any()) open @endif>
            <summary>Tambah pengguna</summary>
            <div class="details-body">
                <form action="{{ route('users.store') }}" method="POST" class="add-grid">
                    @csrf
                    <div class="field">
                        <label for="new-name">Nama lengkap</label>
                        <input id="new-name" name="name" type="text" class="ctrl" value="{{ old('name') }}" required>
                    </div>
                    <div class="field">
                        <label for="new-username">Username</label>
                        <input id="new-username" name="username" type="text" class="ctrl" value="{{ old('username') }}" required>
                    </div>
                    <div class="field">
                        <label for="new-email">Email</label>
                        <input id="new-email" name="email" type="email" class="ctrl" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <label for="new-role">Peran</label>
                        <select id="new-role" name="role" class="ctrl" required>
                            <option value="">Pilih peran</option>
                            <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik</option>
                            <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                            <option value="murid" @selected(old('role') === 'murid')>Murid</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="new-status">Status pembayaran</label>
                        <select id="new-status" name="status_pembayaran" class="ctrl">
                            <option value="belum_lunas">Belum lunas (murid)</option>
                            <option value="lunas" @selected(old('status_pembayaran') === 'lunas')>Lunas</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="new-jenjang">Jenjang</label>
                        <select id="new-jenjang" name="jenjang" class="ctrl">
                            <option value="">Jenjang (murid)</option>
                            @foreach ($jenjangOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('jenjang') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="new-password">Password</label>
                        <input id="new-password" name="password" type="password" class="ctrl"
                               placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="field field-full">
                        <button type="submit" class="btn btn-primary">Tambah pengguna</button>
                    </div>
                </form>
            </div>
        </details>

        <section class="card" aria-labelledby="daftar-heading">
            <h2 id="daftar-heading">Daftar pengguna</h2>
            <div class="table-wrap">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Pembayaran</th>
                            <th>Jenjang</th>
                            <th>Ubah &amp; hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr class="user-row">
                                <td data-label="No">{{ $index + 1 }}</td>
                                <td data-label="Nama"><strong>{{ $user->name }}</strong></td>
                                <td data-label="Username">{{ $user->username }}</td>
                                <td data-label="Email">{{ $user->email }}</td>
                                <td data-label="Peran"><span class="role-chip role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                                <td data-label="Pembayaran">
                                    @if ($user->role === 'murid')
                                        <span class="status {{ $user->status_pembayaran === 'lunas' ? 'status-lunas' : 'status-belum' }}">
                                            {{ $user->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                                        </span>
                                        @if ($user->bukti_pembayaran)
                                            <br>
                                            <a class="back-link" href="{{ route('users.bukti', $user) }}" target="_blank" rel="noopener">Lihat bukti</a>
                                        @endif
                                    @else
                                        <span class="dash">-</span>
                                    @endif
                                </td>
                                <td data-label="Jenjang">
                                    @if ($user->role === 'murid')
                                        {{ $user->murid?->jenjang_label ?? '-' }}
                                    @else
                                        <span class="dash">-</span>
                                    @endif
                                </td>
                                <td data-label="Ubah &amp; hapus">
                                    <div class="row-actions">
                                        <button type="button" class="btn-mini" data-edit-user aria-expanded="false"
                                            aria-controls="editor-{{ $user->id }}" aria-label="Ubah {{ $user->name }}">Ubah</button>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-mini btn-mini-danger"
                                                    aria-label="Hapus {{ $user->name }}">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <tr class="user-edit-row" id="editor-{{ $user->id }}" style="display: none">
                                <td colspan="8">
                                    <div class="row-edit">
                                        <strong>Ubah data {{ $user->name }}</strong>

                                        <form id="edit-{{ $user->id }}" action="{{ route('users.update', $user) }}" method="POST"
                                              data-user-name="{{ $user->name }}" data-payment="{{ $user->status_pembayaran }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="edit-grid">
                                                <div class="field">
                                                    <label for="name-{{ $user->id }}">Nama</label>
                                                    <input id="name-{{ $user->id }}" type="text" name="name"
                                                           class="ctrl" value="{{ $user->name }}" required>
                                                </div>
                                                <div class="field">
                                                    <label for="username-{{ $user->id }}">Username</label>
                                                    <input id="username-{{ $user->id }}" type="text" name="username"
                                                           class="ctrl" value="{{ $user->username }}" required>
                                                </div>
                                                <div class="field">
                                                    <label for="email-{{ $user->id }}">Email</label>
                                                    <input id="email-{{ $user->id }}" type="email" name="email"
                                                           class="ctrl" value="{{ $user->email }}" required>
                                                </div>
                                                <div class="field">
                                                    <label for="role-{{ $user->id }}">Peran</label>
                                                    <select id="role-{{ $user->id }}" name="role" class="ctrl">
                                                        <option value="pemilik" @selected($user->role === 'pemilik')>Pemilik</option>
                                                        <option value="guru" @selected($user->role === 'guru')>Guru</option>
                                                        <option value="murid" @selected($user->role === 'murid')>Murid</option>
                                                    </select>
                                                </div>
                                                <div class="field">
                                                    <label for="jenjang-{{ $user->id }}">Jenjang</label>
                                                    <select id="jenjang-{{ $user->id }}" name="jenjang" class="ctrl">
                                                        <option value="">Jenjang</option>
                                                        @foreach ($jenjangOptions as $key => $label)
                                                            <option value="{{ $key }}" @selected($user->murid?->jenjang === $key)>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($user->isMurid())
                                                    <div class="field">
                                                        <label for="status-{{ $user->id }}">Status pembayaran</label>
                                                        <select id="status-{{ $user->id }}" name="status_pembayaran" class="ctrl" required>
                                                            <option value="belum_lunas" @selected($user->status_pembayaran === 'belum_lunas')>Belum lunas</option>
                                                            <option value="lunas" @selected($user->status_pembayaran === 'lunas')>Lunas</option>
                                                        </select>
                                                    </div>
                                                @endif
                                                <div class="field">
                                                    <label for="password-{{ $user->id }}">Password baru</label>
                                                    <input id="password-{{ $user->id }}" type="password" name="password"
                                                           class="ctrl" placeholder="Kosongkan bila tidak diubah">
                                                </div>
                                            </div>

                                            <div class="row-actions">
                                                <button type="submit" class="btn-mini btn-mini-save">Simpan</button>
                                                <button type="button" class="btn-mini" data-cancel-edit>Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <dialog id="edit-validation" aria-labelledby="validation-title" aria-describedby="validation-errors">
        <h2 id="validation-title">Periksa data pengguna</h2>
        <ul id="validation-errors"></ul>
        <form method="dialog">
            <button class="btn btn-primary btn-block" autofocus>Perbaiki</button>
        </form>
    </dialog>
    <dialog id="payment-dialog" aria-labelledby="payment-title" aria-describedby="payment-message">
        <h2 id="payment-title"></h2>
        <p id="payment-message"></p>
        <form method="dialog">
            <button type="submit" value="cancel" class="btn btn-outline" autofocus>Batal</button>
            <button type="submit" value="accept" class="btn btn-primary">Ya, simpan</button>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
const validationDialog = document.getElementById('edit-validation');
const errorList = document.getElementById('validation-errors');
const paymentDialog = document.getElementById('payment-dialog');

function paymentNotice(message, saved = false) {
    document.getElementById('payment-title').textContent = saved
        ? 'Status pembayaran berhasil diubah' : 'Konfirmasi pembayaran';
    document.getElementById('payment-message').textContent = message;
    paymentDialog.querySelector('[value="cancel"]').hidden = saved;
    paymentDialog.querySelector('[value="accept"]').textContent = saved ? 'Selesai' : 'Ya, simpan';
    paymentDialog.returnValue = 'cancel';
    return new Promise(resolve => {
        paymentDialog.addEventListener('close', () => resolve(paymentDialog.returnValue === 'accept'), { once: true });
        paymentDialog.showModal();
    });
}

function showEditErrors(form, errors) {
    errorList.replaceChildren();
    let firstInvalid;
    for (const [field, messages] of Object.entries(errors)) {
        const input = form.elements.namedItem(field);
        if (input) {
            input.setAttribute('aria-invalid', 'true');
            firstInvalid ??= input;
        }
        for (const message of messages) {
            const item = document.createElement('li');
            item.textContent = message;
            errorList.append(item);
        }
    }
    validationDialog.querySelector('button').textContent = firstInvalid ? 'Perbaiki' : 'Tutup';
    validationDialog.onclose = () => firstInvalid?.focus();
    validationDialog.showModal();
}

document.querySelectorAll('[data-edit-user]').forEach(button => {
    const row = document.getElementById(button.getAttribute('aria-controls'));
    const form = row.querySelector('form');
    const save = form.querySelector('[type="submit"]');
    const cancel = form.querySelector('[data-cancel-edit]');
    function clearErrors() {
        form.querySelectorAll('[aria-invalid]').forEach(input => input.removeAttribute('aria-invalid'));
    }
    function closeEditor() {
        clearErrors();
        form.reset();
        row.style.display = 'none';
        button.setAttribute('aria-expanded', 'false');
        button.focus();
    }
    button.addEventListener('click', () => {
        if (button.getAttribute('aria-expanded') === 'true') return closeEditor();
        row.style.display = '';
        button.setAttribute('aria-expanded', 'true');
        form.elements.namedItem('name').focus();
    });
    cancel.addEventListener('click', closeEditor);
    if (!validationDialog.showModal) return;

    // Laravel memeriksa semua kolom sekaligus, termasuk duplikasi username dan email.
    form.noValidate = true;
    form.addEventListener('input', event => event.target.removeAttribute('aria-invalid'));
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (save.disabled) return;
        clearErrors();
        const data = new FormData(form);
        const status = form.elements.namedItem('status_pembayaran');
        const paymentChanged = status && data.get('role') === 'murid' && status.value !== form.dataset.payment;
        const student = form.dataset.userName;
        const label = status?.selectedOptions[0]?.textContent;
        if (paymentChanged) {
            const previous = form.dataset.payment === 'lunas' ? 'Lunas' : 'Belum lunas';
            const confirmed = await paymentNotice(`Ubah status pembayaran ${student} dari “${previous}” menjadi “${label}”? Perubahan lain pada formulir ini juga akan disimpan.`);
            if (!confirmed) {
                status.focus();
                return;
            }
        }
        const controls = [...document.querySelectorAll('.user-table :enabled:not(option)')];
        controls.forEach(control => control.disabled = true);
        save.textContent = 'Menyimpan…';
        try {
            const response = await fetch(form.action, {
                method: 'POST', body: data, headers: { Accept: 'application/json' },
            });
            if (response.status === 401 || response.status === 419) {
                showEditErrors(form, { session: ['Sesi berakhir. Muat ulang halaman dan masuk kembali.'] });
                return;
            }
            const result = await response.json();
            if (response.status === 422 && result.errors) {
                showEditErrors(form, result.errors);
            } else if (response.ok && result.saved) {
                if (paymentChanged) {
                    await paymentNotice(`Status pembayaran ${student} sekarang “${label}”.`, true);
                }
                location.assign(@json(route('users.index')));
            } else {
                showEditErrors(form, { server: ['Data gagal disimpan. Periksa hak akses atau coba lagi.'] });
            }
        } catch {
            showEditErrors(form, { network: ['Penyimpanan belum dapat dikonfirmasi. Periksa koneksi dan muat ulang halaman.'] });
        } finally {
            controls.forEach(control => control.disabled = false);
            save.textContent = 'Simpan';
        }
    });
});
</script>
@endpush
