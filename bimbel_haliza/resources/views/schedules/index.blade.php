@extends('layouts.app')

@section('title', 'Jadwal')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <div class="page-head">
            <div>
                <span class="eyebrow">Jadwal belajar</span>
                <h1>Jadwal Mata Pelajaran</h1>
                <p>Jadwal kelas Bimbel Haliza untuk jenjang Balita &amp; PAUD, Sekolah Dasar, dan SMP.</p>
            </div>

            @if (auth()->user()->canManageSchedules())
                <a href="{{ route('schedules.create') }}" class="btn btn-primary">+ Tambah jadwal</a>
            @endif
        </div>

        @if ($highlight)
            @php($next = $highlight['schedule'])
            <section class="next-class" aria-label="Jadwal terdekat">
                <div class="next-class-head">
                    <span class="next-class-label">{{ $highlight['label'] }}</span>
                    <span class="next-class-hint">Jadwal terdekat</span>
                </div>

                <div class="next-class-body">
                    <div class="next-class-time">
                        <strong>{{ $next->start_label }}</strong>
                        <span>s.d. {{ $next->end_label }}</span>
                    </div>

                    <div class="next-class-info">
                        <h2>{{ $next->subject }}</h2>
                        <div class="schedule-meta">
                            <span class="chip chip-{{ $next->level }}">{{ $next->level_label }}</span>
                            <span class="next-class-day">{{ $next->day_label }}</span>
                            @if ($next->teacher)
                                <span>Guru: {{ $next->teacher }}</span>
                            @endif
                            @if ($next->room)
                                <span>Ruang: {{ $next->room }}</span>
                            @endif
                        </div>
                        @if ($next->note)
                            <p class="schedule-note">{{ $next->note }}</p>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        @if ($grouped->isNotEmpty())
            <div class="filter-bar day-filter" aria-label="Filter jadwal berdasarkan hari">
                <button type="button" class="filter-btn active" data-day="all" aria-pressed="true">Semua hari</button>
                @foreach ($days as $key => $label)
                    @if ($grouped->has($key))
                        <button type="button" class="filter-btn" data-day="{{ $key }}" aria-pressed="false">{{ $label }}</button>
                    @endif
                @endforeach
            </div>

            @foreach ($grouped as $day => $schedules)
                <section class="schedule-day" data-day="{{ $day }}">
                    <h2>
                        {{ $days[$day] ?? ucfirst($day) }}
                        <span class="count">{{ $schedules->count() }} kelas</span>
                    </h2>

                    <div class="schedule-list">
                        @foreach ($schedules as $schedule)
                            <article class="schedule-card">
                                <div class="schedule-time">
                                    <strong>{{ $schedule->start_label }}</strong>
                                    <span>s.d. {{ $schedule->end_label }}</span>
                                </div>

                                <div class="schedule-info">
                                    <h3>{{ $schedule->subject }}</h3>
                                    <div class="schedule-meta">
                                        <span class="chip chip-{{ $schedule->level }}">{{ $schedule->level_label }}</span>
                                        @if ($schedule->teacher)
                                            <span>Guru: {{ $schedule->teacher }}</span>
                                        @endif
                                        @if ($schedule->room)
                                            <span>Ruang: {{ $schedule->room }}</span>
                                        @endif
                                    </div>
                                    @if ($schedule->note)
                                        <p class="schedule-note">{{ $schedule->note }}</p>
                                    @endif
                                </div>

                                @if (auth()->user()->canManageSchedules())
                                    <div class="schedule-actions">
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="btn-mini">Edit</a>
                                        <form id="delete-schedule-{{ $schedule->id }}" method="POST"
                                              action="{{ route('schedules.destroy', $schedule) }}" hidden>
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" class="btn-mini btn-mini-danger js-delete-schedule"
                                                data-form-id="delete-schedule-{{ $schedule->id }}"
                                                data-subject="{{ $schedule->subject }}"
                                                data-schedule="{{ $schedule->day_label }}, {{ $schedule->start_label }}-{{ $schedule->end_label }}">
                                            Hapus
                                        </button>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @else
            <div class="empty-state">
                <h2>Belum ada jadwal</h2>
                <p>Jadwal mata pelajaran belum ditambahkan.</p>
                @if (auth()->user()->canManageSchedules())
                    <a href="{{ route('schedules.create') }}" class="btn btn-primary">Tambah jadwal pertama</a>
                @endif
            </div>
        @endif
    </main>

    @if (auth()->user()->canManageSchedules())
        <dialog id="deleteDialog" class="confirm-dialog" aria-labelledby="deleteDialogTitle">
            <div class="confirm-body">
                <span class="confirm-icon" aria-hidden="true">!</span>
                <h2 id="deleteDialogTitle">Hapus mata pelajaran ini?</h2>
                <p>
                    Jadwal <strong id="deleteDialogSubject"></strong>
                    <span id="deleteDialogDetail"></span> akan dihapus permanen.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="confirm-actions">
                    <button type="button" class="btn btn-outline" data-confirm-cancel>Batal</button>
                    <button type="button" class="btn btn-danger" data-confirm-delete>Ya, hapus</button>
                </div>
            </div>
        </dialog>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.day-filter .filter-btn');
    const sections = document.querySelectorAll('.schedule-day');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = btn.dataset.day;

            buttons.forEach(function (b) {
                b.classList.toggle('active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });

            sections.forEach(function (section) {
                section.hidden = !(filter === 'all' || section.dataset.day === filter);
            });
        });
    });

    const dialog = document.getElementById('deleteDialog');

    if (!dialog) {
        return;
    }

    const subjectEl = document.getElementById('deleteDialogSubject');
    const detailEl = document.getElementById('deleteDialogDetail');
    const confirmBtn = dialog.querySelector('[data-confirm-delete]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    let formToSubmit = null;

    document.querySelectorAll('.js-delete-schedule').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = document.getElementById(btn.dataset.formId);

            if (!form) {
                return;
            }

            formToSubmit = form;
            subjectEl.textContent = btn.dataset.subject;
            detailEl.textContent = '(' + btn.dataset.schedule + ')';

            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else if (window.confirm('Hapus jadwal ' + btn.dataset.subject + '?')) {
                form.requestSubmit();
            }
        });
    });

    confirmBtn.addEventListener('click', function () {
        if (formToSubmit) {
            formToSubmit.requestSubmit();
        }

        dialog.close();
    });

    cancelBtn.addEventListener('click', function () {
        dialog.close();
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', function () {
        formToSubmit = null;
    });
});
</script>
@endpush