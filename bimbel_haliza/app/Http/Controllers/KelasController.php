<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Murid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $isStudent = $request->user()->isMurid();
        $options = Murid::JENJANG;
        if ($isStudent) {
            $options = array_intersect_key($options, [$request->user()->murid?->jenjang ?? '' => true]);
        }

        return view('kelas.index', [
            'jumlahMurid' => Murid::whereIn('jenjang', array_keys($options))
                ->selectRaw('jenjang, count(*) as jumlah')->groupBy('jenjang')->pluck('jumlah', 'jenjang'),
            'jenjangOptions' => $options,
            'isStudent' => $isStudent,
        ]);
    }

    public function show(Request $request, string $jenjang): View
    {
        abort_unless(array_key_exists($jenjang, Murid::JENJANG), 404);
        $isStudent = $request->user()->isMurid();
        $profile = $isStudent ? $request->user()->murid : null;
        abort_if($isStudent && $profile?->jenjang !== $jenjang, 403);

        $murids = Murid::where('jenjang', $jenjang)->orderBy('nama')->orderBy('id')->get(['id', 'nama']);
        if ($isStudent) {
            $recap = Absensi::where('murid_id', $profile->id)->latest('tanggal')->simplePaginate(15)->fragment('rekap');

            return view('kelas.murid', compact('jenjang', 'murids', 'profile', 'recap'));
        }

        $filter = validator($request->query(), ['tanggal' => ['nullable', 'date_format:Y-m-d']]);
        $tanggal = $filter->passes() ? ($filter->validated()['tanggal'] ?? now()->toDateString()) : now()->toDateString();
        $attendance = Absensi::where('tanggal', $tanggal)->whereIn('murid_id', $murids->pluck('id'))
            ->pluck('status', 'murid_id');

        return view('kelas.show', compact('jenjang', 'murids', 'attendance', 'tanggal'));
    }

    public function saveAttendance(Request $request, string $jenjang): RedirectResponse
    {
        abort_unless(array_key_exists($jenjang, Murid::JENJANG), 404);
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'attendance' => ['required', 'array'],
            'attendance.*' => ['nullable', 'string', Rule::in(array_keys(Absensi::STATUS))],
        ], [
            'tanggal.date_format' => 'Tanggal absensi tidak valid.',
            'attendance.required' => 'Pilih minimal satu status absensi.',
            'attendance.*.in' => 'Status absensi tidak valid.',
        ]);
        $statuses = array_filter($data['attendance']);
        if ($statuses === []) {
            throw ValidationException::withMessages(['attendance' => 'Pilih minimal satu status absensi.']);
        }

        DB::transaction(function () use ($data, $statuses, $jenjang, $request) {
            $ids = Murid::where('jenjang', $jenjang)->whereIntegerInRaw('id', array_keys($statuses))
                ->orderBy('id')->lockForUpdate()->pluck('id');
            if ($ids->count() !== count($statuses) || $ids->contains(fn ($id) => ! array_key_exists($id, $statuses))) {
                throw ValidationException::withMessages(['attendance' => 'Daftar murid berubah atau tidak sesuai dengan kelas. Muat ulang halaman.']);
            }

            $rows = $ids->map(fn ($id) => [
                'murid_id' => $id,
                'guru_id' => $request->user()->id,
                'tanggal' => $data['tanggal'],
                'status' => $statuses[$id],
            ]);
            Absensi::upsert($rows->all(), ['murid_id', 'tanggal'], ['guru_id', 'status']);
        });

        return redirect()->route('kelas.show', ['jenjang' => $jenjang, 'tanggal' => $data['tanggal']])
            ->with('success', 'Absensi berhasil disimpan.');
    }
}
