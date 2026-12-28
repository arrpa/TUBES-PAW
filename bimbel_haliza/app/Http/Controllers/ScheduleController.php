<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $now = now();
        $day = Schedule::dayKeyForIso($now->dayOfWeekIso);
        $classes = collect();

        if ($day && (! $user->isMurid() || $user->murid?->jenjang)) {
            $classes = Schedule::where('day', $day)
                ->when($user->isMurid(), fn ($query) => $query->where('level', $user->murid->jenjang))
                ->when($user->isGuru(), fn ($query) => $query->whereRaw('LOWER(TRIM(teacher)) = LOWER(?)', [trim($user->name)]))
                ->orderBy('start_time')->get();
        }

        return view('dashboard', compact('user', 'now', 'classes'));
    }

    /**
     * Tampilkan jadwal, dikelompokkan per hari.
     */
    public function index(): View
    {
        $dayOrder = array_flip(array_keys(Schedule::DAYS));

        $grouped = Schedule::query()
            ->orderBy('start_time')
            ->get()
            ->sortBy(fn (Schedule $schedule) => sprintf(
                '%d-%s',
                $dayOrder[$schedule->day] ?? 99,
                $schedule->start_time
            ))
            ->groupBy('day');

        return view('schedules.index', [
            'grouped' => $grouped,
            'days' => Schedule::DAYS,
            'levels' => Schedule::LEVELS,
            'highlight' => Schedule::nearestHighlight(),
        ]);
    }

    /**
     * Form tambah jadwal (guru & pemilik).
     */
    public function create(): View
    {
        return view('schedules.create', [
            'days' => Schedule::DAYS,
            'levels' => Schedule::LEVELS,
        ]);
    }

    /**
     * Simpan jadwal baru (guru & pemilik).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        Schedule::create($data);

        return redirect()
            ->route('schedules.index')
            ->with('status', 'Jadwal '.$data['subject'].' berhasil ditambahkan.');
    }

    /**
     * Form edit jadwal (guru & pemilik).
     */
    public function edit(Schedule $schedule): View
    {
        return view('schedules.edit', [
            'schedule' => $schedule,
            'days' => Schedule::DAYS,
            'levels' => Schedule::LEVELS,
        ]);
    }

    /**
     * Perbarui jadwal (guru & pemilik).
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $data = $this->validatedData($request);

        $schedule->update($data);

        return redirect()
            ->route('schedules.index')
            ->with('status', 'Jadwal '.$data['subject'].' berhasil diperbarui.');
    }

    /**
     * Hapus jadwal (guru & pemilik).
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        $subject = $schedule->subject;
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('status', 'Jadwal '.$subject.' berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk tambah/ubah jadwal.
     *
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:'.implode(',', array_keys(Schedule::LEVELS))],
            'day' => ['required', 'in:'.implode(',', array_keys(Schedule::DAYS))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'teacher' => ['nullable', 'string', 'max:100'],
            'room' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'subject.required' => 'Mata pelajaran wajib diisi.',
            'subject.max' => 'Nama mata pelajaran maksimal 100 karakter.',
            'level.required' => 'Jenjang wajib dipilih.',
            'level.in' => 'Jenjang tidak valid.',
            'day.required' => 'Hari wajib dipilih.',
            'day.in' => 'Hari tidak valid.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai tidak valid.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Format jam selesai tidak valid.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'teacher.max' => 'Nama guru maksimal 100 karakter.',
            'room.max' => 'Ruang maksimal 50 karakter.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ]);
    }
}
