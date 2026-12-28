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
                                        @if ($user->status_pembayaran === 'lunas')
                                            <span class="status status-lunas">Lunas</span>
                                        @else
                                            <span class="status status-belum">Belum lunas</span>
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
                                <td data-label="Aksi">
                                    @if ($user->id !== auth()->id())
                                        <button type="submit" form="delete-{{ $user->id }}" class="btn-mini btn-mini-danger"
                                            aria-label="Hapus {{ $user->name }}">Hapus</button>
                                    @else
                                        <span class="dash">-</span>
                                    @endif
                                </td>
                            </tr>

                            <tr class="user-edit-row">
                                <td colspan="8">
                                    <details class="row-edit">
                                        <summary>Ubah data {{ $user->name }}</summary>

                                        <form id="edit-{{ $user->id }}" action="{{ route('users.update', $user) }}" method="POST">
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
                                                    <label for="status-{{ $user->id }}">Status pembayaran</label>
                                                    <select id="status-{{ $user->id }}" name="status_pembayaran" class="ctrl">
                                                        <option value="belum_lunas" @selected($user->status_pembayaran === 'belum_lunas')>Belum lunas</option>
                                                        <option value="lunas" @selected($user->status_pembayaran === 'lunas')>Lunas</option>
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
                                                <div class="field">
                                                    <label for="password-{{ $user->id }}">Password baru</label>
                                                    <input id="password-{{ $user->id }}" type="password" name="password"
                                                           class="ctrl" placeholder="Kosongkan bila tidak diubah">
                                                </div>
                                            </div>

                                            <div class="row-actions">
                                                <button type="submit" class="btn-mini btn-mini-save">Simpan</button>
                                            </div>
                                        </form>
                                    </details>

                                    @if ($user->id !== auth()->id())
                                        <form id="delete-{{ $user->id }}" class="visually-hidden-form"
                                              action="{{ route('users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
