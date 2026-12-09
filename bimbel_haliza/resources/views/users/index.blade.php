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

        <section class="card" aria-labelledby="tambah-heading">
            <h2 id="tambah-heading">Tambah pengguna baru</h2>
            <form action="{{ route('users.store') }}" method="POST" class="add-grid">
                @csrf
                <input type="text" name="name" class="ctrl" placeholder="Nama lengkap" value="{{ old('name') }}" required>
                <input type="text" name="username" class="ctrl" placeholder="Username" value="{{ old('username') }}" required>
                <input type="email" name="email" class="ctrl" placeholder="Email" value="{{ old('email') }}" required>
                <select name="role" class="ctrl" required>
                    <option value="">Pilih peran</option>
                    <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik</option>
                    <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                    <option value="murid" @selected(old('role') === 'murid')>Murid</option>
                </select>
                <select name="status_pembayaran" class="ctrl">
                    <option value="belum_lunas">Belum lunas (murid)</option>
                    <option value="lunas" @selected(old('status_pembayaran') === 'lunas')>Lunas</option>
                </select>
                <select name="jenjang" class="ctrl">
                    <option value="">Jenjang (murid)</option>
                    @foreach ($jenjangOptions as $key => $label)
                        <option value="{{ $key }}" @selected(old('jenjang') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="password" name="password" class="ctrl" placeholder="Password (min. 6 karakter)" required>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </form>
        </section>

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
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="role-chip role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                                <td>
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
                                <td>
                                    @if ($user->role === 'murid')
                                        {{ $user->murid?->jenjang_label ?? '-' }}
                                    @else
                                        <span class="dash">-</span>
                                    @endif
                                </td>
                                <td>
                                    <form id="edit-{{ $user->id }}" action="{{ route('users.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="edit-grid">
                                            <input type="text" name="name" class="ctrl" value="{{ $user->name }}" aria-label="Nama" required>
                                            <input type="text" name="username" class="ctrl" value="{{ $user->username }}" aria-label="Username" required>
                                            <input type="email" name="email" class="ctrl" value="{{ $user->email }}" aria-label="Email" required>
                                            <select name="role" class="ctrl" aria-label="Peran">
                                                <option value="pemilik" @selected($user->role === 'pemilik')>Pemilik</option>
                                                <option value="guru" @selected($user->role === 'guru')>Guru</option>
                                                <option value="murid" @selected($user->role === 'murid')>Murid</option>
                                            </select>
                                            <select name="status_pembayaran" class="ctrl" aria-label="Status pembayaran">
                                                <option value="belum_lunas" @selected($user->status_pembayaran === 'belum_lunas')>Belum lunas</option>
                                                <option value="lunas" @selected($user->status_pembayaran === 'lunas')>Lunas</option>
                                            </select>
                                            <select name="jenjang" class="ctrl" aria-label="Jenjang">
                                                <option value="">Jenjang</option>
                                                @foreach ($jenjangOptions as $key => $label)
                                                    <option value="{{ $key }}" @selected($user->murid?->jenjang === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <input type="password" name="password" class="ctrl" placeholder="Password baru (opsional)" aria-label="Password baru">
                                        </div>
                                    </form>

                                    <div class="row-actions">
                                        <button type="submit" form="edit-{{ $user->id }}" class="btn-mini btn-mini-save">Simpan</button>
                                        @if ($user->id !== auth()->id())
                                            <button type="submit" form="delete-{{ $user->id }}" class="btn-mini btn-mini-danger">Hapus</button>
                                        @endif
                                    </div>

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
