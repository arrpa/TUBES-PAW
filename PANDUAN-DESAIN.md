# Panduan implementasi desain Bimbel Haliza

**Untuk DeepSeek V4.1 Free.** Kerjakan tahap pertama: perbaiki tampilan website Laravel yang sudah ada. Mulai dari CSS dan komponen bersama, lalu terapkan ke halaman aktif. Gunakan bahasa Indonesia untuk seluruh antarmuka.

## 1. Keputusan desain yang wajib diikuti

1. **Utamakan desain.** Perbaiki hierarki informasi, tipografi, warna, jarak, tata letak, dan tampilan mobile. Pertahankan fungsi dan hak akses yang ada.
2. **Tanpa ikon atau emoji.** Gunakan nama Bimbel Haliza sebagai logo teks dan kata kerja yang jelas untuk semua aksi. Jangan menambahkan pustaka ikon, maskot, SVG pengganti, atau simbol dekoratif melalui CSS.
3. **Pertahankan palet awal.** Biru cerah dan kuning tetap menjadi identitas utama. Perkuat peran navy `#11325E` yang sudah tersedia di CSS untuk judul, teks penting, serta bidang dengan tulisan putih.

Tujuan desain: murid dapat segera menemukan jadwal, guru dapat menemukan aksi pengelolaan jadwal, dan pemilik dapat membuka data pengguna. Berikan kesan ramah lewat bentuk huruf dan warna. Pada halaman kerja, dahulukan keterbacaan jadwal dan tabel.

## 2. Mulai dari file yang benar

Direktori aplikasi: `bimbel_haliza/`. Semua path berikut relatif terhadap direktori tersebut.

| File | Tugas |
|---|---|
| `resources/views/layouts/app.blade.php` | Periksa font, viewport, dan stylesheet yang dimuat. |
| `public/css/app.css` | Edit stylesheet aktif di sini. Rapikan aturan lama langsung di blok terkait. |
| `resources/views/partials/brand.blade.php` | Ubah logo menjadi teks. Pertahankan tautan dan tagline dinamis. |
| `resources/views/partials/navbar.blade.php` | Rapikan menu, status aktif, identitas akun, dan tombol Keluar. |
| `resources/views/auth/login.blade.php`, `register.blade.php` | Tata ulang panel informasi dan formulir. |
| `resources/views/dashboard.blade.php` | Utamakan akses jadwal, lalu program dan promo. |
| `resources/views/schedules/` | Sesuaikan `index`, `create`, `edit`, dan `_form`. |
| `resources/views/users/index.blade.php` | Rapikan formulir dan tabel pemilik. |
| `resources/views/errors/403.blade.php` | Sesuaikan pesan dan aksi kembali. |

Layout aktif memuat `asset('css/app.css')`. Jangan mengerjakan `resources/css/app.css` atau halaman bawaan Laravel `welcome.blade.php`. Gunakan Blade, CSS, dan JavaScript yang sudah ada. Tidak perlu migrasi ke Tailwind, instalasi paket, atau pemisahan file CSS pada tahap ini.

**Batas perubahan:** jangan ubah route, controller, model, database, autentikasi, atau izin pengguna. Pertahankan `@csrf`, `@method`, kondisi role, nama input, validasi, `old()`, tampilan pesan, dan pengiriman form. Periksa ketergantungan JavaScript sebelum mengubah `id`, class, atau atribut `data-*`. Jangan mengarang kelas, jadwal, statistik, atau isi promo.

## 3. Sistem visual

### Warna

Gunakan variabel `:root` yang sudah ada, tanpa mengganti nilai aslinya. Pilih warna berdasarkan fungsi berikut.

| Variabel | Nilai | Penggunaan |
|---|---|---|
| `--blue` | `#1894E8` | Bidang aksen, garis penanda aktif, aksen panel login dan beranda |
| `--blue-dark` | `#0E74C7` | Tombol utama dengan teks putih, tautan di atas putih |
| `--navy` | `#11325E` | Nama brand di latar terang, judul, waktu kelas, panel jadwal terdekat, hover tombol utama |
| `--yellow` | `#FFD43B` | Aksi utama di panel gelap atau garis penekanan, selalu dengan teks navy |
| `--yellow-soft` | `#FFF6C7` | Latar menu aktif dan kategori SD |
| `--sky` | `#F3F9FF` | Latar halaman |
| `--paper` | `#FFFFFF` | Form, tabel, navigasi, dan permukaan konten |
| `--ink` / `--muted` | `#172B4D` / `#526785` | Teks isi dan keterangan di latar terang |
| `--line` | `#D5E4F4` | Pemisah baris dan batas panel |
| `--coral` / `--mint` | `#FF6B6B` / `#2EC4B6` | Aksen jenjang PAUD dan SMP |
| `--danger` / `--danger-bg` | `#C92A2A` / `#FFF1F0` | Kesalahan dan tindakan hapus |

Putih di atas biru cerah hanya menghasilkan kontras sekitar 3,26:1. Untuk tombol dengan teks normal putih, gunakan `--blue-dark` (4,84:1) atau `--navy` (12,79:1). Pertahankan biru cerah sebagai aksen yang terlihat jelas, misalnya pita di tepi panel utama. Hindari teks putih transparan di bidang biru cerah.

Samakan penanda jenjang pada semua halaman: PAUD memakai coral muda `#FFE9E9`, SD kuning muda `#FFF6C7`, SMP mint muda `#E4F7F5`. Gunakan teks navy dan tulis nama jenjang. Status pembayaran juga harus selalu memiliki label teks.

### Tipografi dan ukuran

Pertahankan Fredoka untuk nama brand, judul, dan sapaan. Gunakan Plus Jakarta Sans untuk navigasi, teks isi, tombol, input, serta tabel. Font sudah dimuat oleh layout. Jika memakai bobot 600 untuk Plus Jakarta Sans, sertakan bobot tersebut pada permintaan font yang ada.

| Elemen | Desktop | Ponsel |
|---|---:|---:|
| Sapaan utama | 40px | 30px |
| Judul halaman | 32px | 26px |
| Judul bagian | 24px | 22px |
| Judul kelas atau program | 20px | 18px |
| Isi dan input | 16px | 16px |
| Tombol dan navigasi | 15px | 15px |
| Label dan keterangan | 14px | 14px |

- Tinggi baris judul 1,2 dan teks isi 1,5. Gunakan `clamp()` bila sesuai.
- Lebar konten maksimum 1120px, rata tengah. Padding samping 24px pada desktop dan 16px pada ponsel.
- Gunakan skala jarak 4, 8, 12, 16, 24, 32, dan 48px. Dekatkan label dengan inputnya. Beri jarak 32px antarbagian utama.
- Pertahankan radius panel utama 26px dan kartu 18px. Gunakan 12px untuk tombol dan input. Bentuk kapsul hanya untuk label status atau filter ringkas.
- Gunakan garis tipis untuk membedakan baris. Hindari membungkus setiap informasi dalam kartu terpisah. Gunakan bayangan terutama pada dialog.
- Target sentuh minimal 44px. Fokus keyboard harus terlihat di latar terang maupun gelap. Hormati `prefers-reduced-motion`.

## 4. Daftar penghapusan ikon dan emoji

Hapus markup terkait, lalu bersihkan CSS yang sudah tidak terpakai. Jangan sekadar menyembunyikannya dengan `display: none`.

| Lokasi | Perubahan |
|---|---|
| `partials/brand.blade.php` | Hapus `.brand-badge` beserta SVG bintang. Tampilkan **Bimbel Haliza** dengan Fredoka tebal dan tagline lebih kecil. |
| `partials/navbar.blade.php` | Hapus avatar inisial dekoratif. Pertahankan nama pengguna, peran, dan tombol **Keluar**. |
| Login dan register | Hapus `.side-sun` dan `.dot` dekoratif. Tampilkan jenjang sebagai teks. Pertahankan tombol teks **Lihat** dan **Sembunyikan** untuk sandi. |
| Dashboard | Hapus emoji sapaan, `.stat-icon`, `.level-emoji`, dan `.side-sun`. Ratakan ulang judul dan isi agar tidak ada ruang kosong bekas ikon. |
| Jadwal | Ubah `+ Tambah jadwal` menjadi **Tambah jadwal**. Hapus `.confirm-icon` berisi tanda seru dari dialog, pertahankan judul dan detail jadwal. |
| Tambah dan edit jadwal | Hapus `&larr;` sebelum teks **Kembali ke jadwal**. |

Gunakan tombol teks **Ubah**, **Hapus**, **Simpan**, atau **Batal**. Jangan menggantinya dengan menu tiga titik, panah, atau ikon lainnya. Pertahankan kontrol bawaan browser seperti pemilih waktu dan dropdown. Poster promo adalah konten; jangan menghapus, menggambar ulang, atau mengubah file gambar asli.

## 5. Tata letak per halaman

### Navigasi bersama

Pada desktop, letakkan nama brand di kiri, menu di tengah, serta nama, peran, dan Keluar di kanan. Pertahankan navbar sticky. Gunakan navy pada menu aktif dengan latar kuning muda dan `aria-current` yang sesuai. Urutan menu: **Beranda, Jadwal, Program, Promo**, lalu **Data Pengguna** hanya untuk pemilik. Menu Program tetap menuju `#jenjang` dan Promo menuju `#promo`. Beri `scroll-margin-top` pada target agar judul tidak tertutup navbar.

Pada layar sempit, pisahkan identitas dan menu menjadi dua baris atau lebih bila perlu. Izinkan menu membungkus. Jangan menghilangkan akses ke Data Pengguna atau Keluar. Hindari navbar sticky yang menutupi sebagian besar layar ponsel.

### Login dan daftar

Desktop: dua kolom seimbang. Panel kiri memuat logo teks, satu judul, deskripsi singkat, dan daftar jenjang. Gunakan navy dengan teks putih, tepi biru cerah dan satu garis kuning pendek sebagai penekanan. Panel kanan berlatar `--sky`, dengan formulir putih selebar maksimal 420px. Gunakan tombol utama selebar form.

Ponsel: tampilkan brand singkat lalu form. Pindahkan deskripsi panjang setelah form atau ringkas. Jaga urutan baca dan fokus tetap masuk akal. Pertahankan field khusus registrasi, validasi, tombol tampilkan sandi, tautan antarhalaman, serta pengisian akun contoh. Akun contoh dapat diletakkan di bawah form dalam `<details>` berjudul **Akun contoh**.

### Beranda

Tujuan utama: pengguna langsung mengetahui cara membuka jadwal. Hindari banner tinggi yang mendorong seluruh informasi ke bawah layar.

```text
Bimbel Haliza       Beranda   Jadwal   Program   Promo       Akun   Keluar

Halo, [nama pengguna]                                  [Lihat jadwal]
[Jenjang jika tersedia atau keterangan singkat sesuai peran]

Program belajar
Balita dan PAUD           Sekolah Dasar              SMP
Usia dan deskripsi        Kelas dan deskripsi        Kelas dan deskripsi

Promo bulan ini                                      [Filter yang ada]
[Poster dan keterangan]                [Poster dan keterangan]
```

- Gunakan panel sapaan navy dengan aksen biru cerah dan tombol kuning bertuliskan **Lihat jadwal** menuju `route('schedules.index')`. Posisikan tombol setelah teks pada ponsel.
- Murid: tampilkan jenjang hanya jika relasi murid tersedia. Guru: gunakan sapaan tentang kegiatan mengajar. Pemilik: pastikan akses **Data Pengguna** mudah ditemukan. Gunakan kondisi role yang sudah ada.
- Hapus ajakan **Pilih jenjang** karena bagian tersebut hanya menampilkan informasi. Gunakan judul **Program belajar** dan pertahankan `id="jenjang"`.
- Ringkas statistik lama menjadi satu baris informasi teks jika datanya dapat dipastikan. Hilangkan klaim statis seperti jumlah kelas yang tidak didukung data. Jangan menambahkan angka contoh.
- Program disusun dalam tiga kolom dengan garis atas berwarna sesuai jenjang, satu kolom di ponsel. Judul dan kelompok usia harus terbaca tanpa ikon.
- Pertahankan `id="promo"`, perulangan `$promos`, `alt`, `loading="lazy"`, dan rasio asli poster. Dua kolom pada desktop, satu pada ponsel. Jangan memotong teks pada poster.
- Saat ini keempat promo di `routes/web.php` memakai `level = all`. Tampilkan filter hanya jika ada kategori spesifik. Pertahankan logika filter dan `aria-pressed` ketika tersedia. Jangan mengarang judul penawaran.

**Catatan data:** route dashboard saat ini hanya memasok `$promos` secara eksplisit. Jangan menyalin komponen `$highlight` dari halaman jadwal ke dashboard sebelum datanya tersedia. Jangan menjalankan query di Blade. Gunakan tautan jadwal sebagai aksi utama tahap ini.

### Jadwal dan form jadwal

1. Letakkan judul dan tombol **Tambah jadwal** pada satu baris di desktop. Pertahankan `canManageSchedules()` untuk kontrol pengelolaan.
2. Pertahankan `$highlight` jika tersedia. Gunakan panel navy, label kuning dengan teks navy, waktu besar di kiri, mata pelajaran dan detail di kanan. Susun vertikal di ponsel.
3. Pertahankan filter hari dan kelompok per hari. Susun kelas seperti agenda: kolom waktu rata kiri, mata pelajaran paling menonjol, lalu jenjang, guru, ruang, dan catatan. Gunakan garis pemisah antarbaris.
4. Pada ponsel, letakkan waktu di atas mata pelajaran dan tindakan setelah detail. Pastikan nama panjang dapat membungkus. Pertahankan kondisi jadwal kosong, pesan sukses, dan konfirmasi hapus.
5. Form tambah dan edit tetap menggunakan `_form.blade.php`. Susun waktu mulai dan selesai berdampingan pada desktop, satu kolom pada ponsel. Pertahankan label, pesan kesalahan, Simpan, Batal, dan Kembali ke jadwal.

### Data pengguna

Utamakan daftar pengguna. Letakkan formulir tambah di atas tabel dalam `<details>` dengan judul **Tambah pengguna**. Buka otomatis jika validasi penambahan gagal. Jika sulit membedakan sumber error dengan data yang ada, biarkan form tetap terlihat agar pesan tidak tersembunyi.

- Berikan label permanen dengan `for` dan `id` yang cocok untuk setiap input. Placeholder hanya sebagai contoh.
- Ratakan kolom tabel, bedakan header dengan latar biru muda, gunakan baris putih dan pemisah tipis. Pertahankan semua data, aksi edit, dan konfirmasi hapus.
- Tampilkan **Lunas** atau **Belum lunas** sebagai teks berwarna kontras. Pastikan semua kontrol edit memiliki nama aksesibel yang membedakan pengguna terkait.
- Pada layar sempit, hanya pembungkus tabel yang boleh digeser horizontal. Pastikan tombol Simpan dan Hapus tetap dapat dijangkau dengan keyboard.

### Halaman 403

Gunakan angka 403, judul **Akses ditolak**, penjelasan singkat, serta satu tombol kembali sesuai kondisi autentikasi yang sudah ada. Tidak perlu ilustrasi atau ikon peringatan.

## 6. Urutan kerja untuk DeepSeek

Kerjakan satu kelompok file dalam satu waktu. Baca file terkait sebelum mengedit, lalu periksa hasilnya sebelum berpindah tahap.

1. `public/css/app.css`, layout, brand, dan navbar. Tetapkan warna, tipografi, tombol, form, dan fokus keyboard.
2. Login dan registrasi. Periksa desktop dan ponsel.
3. Dashboard. Periksa tautan jadwal, program, dan promo untuk setiap role.
4. Jadwal, form, dialog, data pengguna, dan halaman 403.
5. Bersihkan selector ikon yang tidak lagi dipakai. Periksa perubahan dengan `git diff --check` dan tinjau `git diff`.

Jika konteks terbatas, selesaikan kelompok yang sedang dikerjakan, catat file yang sudah diubah dan pemeriksaan yang tersisa, lalu lanjutkan dari kelompok berikutnya. Jangan menimpa perubahan pengguna atau menulis ulang seluruh aplikasi.

## 7. Kriteria selesai

- [ ] Semua halaman aktif bebas dari ikon dan emoji antarmuka, termasuk logo bintang, ikon statistik, dan simbol pada tombol.
- [ ] Biru cerah, kuning, dan navy tetap terlihat sebagai identitas Haliza. Teks normal memiliki kontras minimal 4,5:1.
- [ ] Pada lebar 360px, 768px, dan 1440px tidak ada konten terpotong, tombol bertumpuk, atau scroll horizontal seluruh halaman.
- [ ] Nama pengguna panjang, pesan validasi, jadwal kosong, dan promo tanpa kategori spesifik tidak merusak layout.
- [ ] Login, registrasi, tampilkan sandi, akun contoh, navigasi, dan logout tetap berfungsi.
- [ ] Murid dapat melihat jadwal. Guru dan pemilik tetap dapat mengelola jadwal. Hanya pemilik yang melihat menu Data Pengguna.
- [ ] Filter hari, dialog hapus, perubahan data, dan pesan sukses atau gagal tetap berfungsi. Uji tindakan yang mengubah data hanya pada data uji lokal.
- [ ] Navigasi keyboard, fokus, label form, dan `prefers-reduced-motion` tetap berfungsi.
- [ ] Jika dependensi Laravel tersedia, jalankan `php artisan view:cache` dari `bimbel_haliza/` untuk memeriksa kompilasi Blade, lalu `php artisan view:clear`. Periksa tampilan di browser jika aplikasi dapat dijalankan.

Saat selesai, laporkan file yang diubah, hasil pemeriksaan, dan hal yang belum dapat diverifikasi. Jangan mengklaim pengujian browser bila hanya memeriksa kode.

## 8. Di luar tahap desain

Tunda jadwal personal berdasarkan akun, statistik pemilik, ringkasan pembayaran di beranda, pencarian pengguna, pagination, serta pengelolaan kategori promo. Fitur tersebut memerlukan keputusan data atau perubahan fungsi terpisah. Fokus tahap ini adalah membuat halaman yang sudah tersedia lebih mudah dibaca dan digunakan.
