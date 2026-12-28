<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\NilaiMurid;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MuridController extends Controller
{
    /**
     * Daftar murid dengan filter nama, jenjang, dan performa.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenjang' => ['nullable', Rule::in(array_keys(Murid::JENJANG))],
            'performa' => ['nullable', Rule::in(['berprestasi', 'aman', 'perlu-perhatian', 'belum-dinilai'])],
        ]);

        $query = Murid::query()
            ->with(['user', 'nilai'])
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query
                ->where('nama', 'like', '%'.$search.'%'))
            ->when($filters['jenjang'] ?? null, fn (Builder $query, string $jenjang) => $query
                ->where('jenjang', $jenjang));

        $averageSql = '(select avg(skor) from nilai_murid where nilai_murid.murid_id = murid.id)';

        match ($filters['performa'] ?? null) {
            'belum-dinilai' => $query->doesntHave('nilai'),
            'berprestasi' => $query->whereRaw($averageSql.' >= ?', [Murid::BATAS_PRESTASI]),
            'aman' => $query->whereRaw($averageSql.' >= ? and '.$averageSql.' < ?', [70, Murid::BATAS_PRESTASI]),
            'perlu-perhatian' => $query->whereRaw($averageSql.' < ?', [70]),
            default => null,
        };

        return view('murid.index', [
            'murids' => $query->orderBy('nama')->paginate(15)->withQueryString(),
            'filters' => $filters,
            'jenjangOptions' => Murid::JENJANG,
        ]);
    }

    /**
     * Form tambah profil murid.
     */
    public function create(): View
    {
        return view('murid.create', [
            'murid' => new Murid,
            'users' => $this->availableStudentUsers(),
            'jenjangOptions' => Murid::JENJANG,
        ]);
    }

    /**
     * Simpan profil murid baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data) {
            $murid = Murid::create($data);
            $murid->user?->update(['name' => $murid->nama]);
        });

        return redirect()->route('murid.index')->with('success', 'Data murid berhasil ditambahkan.');
    }

    /**
     * Detail dan rapor murid.
     */
    public function show(Murid $murid): View
    {
        return $this->reportView($murid, true);
    }

    /**
     * Form ubah profil murid.
     */
    public function edit(Murid $murid): View
    {
        return view('murid.edit', [
            'murid' => $murid->load('user'),
            'users' => $this->availableStudentUsers($murid),
            'jenjangOptions' => Murid::JENJANG,
        ]);
    }

    /**
     * Perbarui profil murid.
     */
    public function update(Request $request, Murid $murid): RedirectResponse
    {
        $data = $this->validatedData($request, $murid);

        DB::transaction(function () use ($data, $murid) {
            $murid->update($data);
            $murid->user?->update(['name' => $murid->nama]);
        });

        return redirect()->route('murid.show', $murid)->with('success', 'Data murid berhasil diperbarui.');
    }

    /**
     * Hapus profil murid beserta seluruh nilai terkait.
     */
    public function destroy(Murid $murid): RedirectResponse
    {
        $name = $murid->nama;
        $murid->delete();

        return redirect()->route('murid.index')->with('success', 'Data murid '.$name.' berhasil dihapus.');
    }

    /**
     * Tambahkan nilai baru dan catat guru yang sedang login.
     */
    public function storeNilai(Request $request, Murid $murid): RedirectResponse
    {
        $murid->nilai()->create($this->validatedNilai($request) + [
            'guru_id' => $request->user()->id,
        ]);

        return redirect()->route('murid.show', $murid)->with('success', 'Nilai berhasil ditambahkan.');
    }

    /**
     * Perbarui nilai yang dimiliki murid pada URL.
     */
    public function updateNilai(Request $request, Murid $murid, NilaiMurid $nilai): RedirectResponse
    {
        abort_unless($nilai->murid_id === $murid->id, 404);

        $nilai->update($this->validatedNilai($request) + [
            'guru_id' => $request->user()->id,
        ]);

        return redirect()->route('murid.show', $murid)->with('success', 'Nilai berhasil diperbarui.');
    }

    /**
     * Hapus nilai milik murid pada URL.
     */
    public function destroyNilai(Murid $murid, NilaiMurid $nilai): RedirectResponse
    {
        abort_unless($nilai->murid_id === $murid->id, 404);

        $nilai->delete();

        return redirect()->route('murid.show', $murid)->with('success', 'Nilai berhasil dihapus.');
    }

    /**
     * Unduh rapor sebagai CSV; murid hanya dapat mengekspor rapornya sendiri.
     */
    public function exportCsv(Murid $murid): StreamedResponse
    {
        $this->authorizeMuridAccess($murid);
        $murid->load(['nilai' => fn ($query) => $query->with('guru')->orderByDesc('tanggal_penilaian')]);

        $filename = 'rapor-'.str($murid->nama)->slug().'.csv';

        return response()->streamDownload(function () use ($murid) {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka output CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tanggal', 'Mata Pelajaran', 'Kategori', 'Skor', 'Catatan', 'Guru']);

            foreach ($murid->nilai as $nilai) {
                fputcsv($output, [
                    $nilai->tanggal_penilaian->format('Y-m-d'),
                    $this->safeCsvText($nilai->mata_pelajaran),
                    NilaiMurid::KATEGORI[$nilai->kategori] ?? $this->safeCsvText($nilai->kategori),
                    $nilai->skor,
                    $this->safeCsvText($nilai->catatan ?? ''),
                    $this->safeCsvText($nilai->guru?->name ?? ''),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Rapor hanya untuk profil yang terhubung ke akun murid yang sedang login.
     */
    public function raporSaya(Request $request): View
    {
        $murid = $request->user()->murid()->firstOrFail();

        return $this->reportView($murid, false);
    }

    /**
     * Ekspor rapor sendiri tanpa menerima ID murid dari request.
     */
    public function exportRaporSaya(Request $request): StreamedResponse
    {
        $murid = $request->user()->murid()->firstOrFail();

        return $this->exportCsv($murid);
    }

    private function reportView(Murid $murid, bool $canManage): View
    {
        $murid->load([
            'user',
            'nilai' => fn ($query) => $query->with('guru')->orderByDesc('tanggal_penilaian')->orderByDesc('id'),
        ]);

        return view('murid.show', [
            'murid' => $murid,
            'canManage' => $canManage,
            'kategoriOptions' => NilaiMurid::KATEGORI,
        ]);
    }

    private function authorizeMuridAccess(Murid $murid): void
    {
        if (auth()->user()->role === 'murid' && $murid->user_id !== auth()->id()) {
            abort(403, 'Anda hanya dapat melihat rapor milik sendiri.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Murid $murid = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', Rule::in(array_keys(Murid::JENJANG))],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'murid'),
                Rule::unique('murid', 'user_id')->ignore($murid?->id),
            ],
        ], [
            'nama.required' => 'Nama murid wajib diisi.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.in' => 'Jenjang tidak valid.',
            'user_id.exists' => 'Akun yang dipilih bukan akun murid yang valid.',
            'user_id.unique' => 'Akun tersebut sudah terhubung ke profil murid lain.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedNilai(Request $request): array
    {
        return $request->validate([
            'mata_pelajaran' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(array_keys(NilaiMurid::KATEGORI))],
            'skor' => ['required', 'numeric', 'between:0,100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'tanggal_penilaian' => ['required', 'date'],
        ], [
            'mata_pelajaran.required' => 'Mata pelajaran wajib diisi.',
            'mata_pelajaran.max' => 'Mata pelajaran maksimal 100 karakter.',
            'kategori.required' => 'Kategori penilaian wajib dipilih.',
            'kategori.in' => 'Kategori penilaian tidak valid.',
            'skor.required' => 'Skor wajib diisi.',
            'skor.numeric' => 'Skor harus berupa angka.',
            'skor.between' => 'Skor harus berada di antara 0 dan 100.',
            'catatan.max' => 'Catatan maksimal 2.000 karakter.',
            'tanggal_penilaian.required' => 'Tanggal penilaian wajib diisi.',
            'tanggal_penilaian.date' => 'Tanggal penilaian tidak valid.',
        ]);
    }

    /**
     * @return Collection<int, User>
     */
    private function availableStudentUsers(?Murid $current = null): Collection
    {
        return User::query()
            ->where('role', 'murid')
            ->where(function (Builder $query) use ($current) {
                $query->whereDoesntHave('murid');

                if ($current?->user_id) {
                    $query->orWhere('id', $current->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    private function safeCsvText(string $value): string
    {
        return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
