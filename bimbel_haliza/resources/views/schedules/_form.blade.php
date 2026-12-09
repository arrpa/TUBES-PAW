@php
    $schedule = $schedule ?? null;
    $currentLevel = old('level', $schedule->level ?? 'sd');
    $currentDay = old('day', $schedule->day ?? 'senin');
@endphp

<div class="form-card">
    <form method="POST" action="{{ $action }}">
        @csrf
        @if (($method ?? 'POST') !== 'POST')
            @method($method)
        @endif

        <div class="form-grid">
            <div class="field field-full">
                <label for="subject">Mata pelajaran</label>
                <input id="subject" name="subject" type="text" maxlength="100" required
                       value="{{ old('subject', $schedule->subject ?? '') }}"
                       placeholder="Contoh: Matematika">
                @error('subject')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="level">Jenjang</label>
                <select id="level" name="level" required>
                    @foreach ($levels as $key => $label)
                        <option value="{{ $key }}" @selected($currentLevel === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('level')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="day">Hari</label>
                <select id="day" name="day" required>
                    @foreach ($days as $key => $label)
                        <option value="{{ $key }}" @selected($currentDay === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('day')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="start_time">Jam mulai</label>
                <input id="start_time" name="start_time" type="time" required
                       value="{{ old('start_time', $schedule->start_label ?? '') }}">
                @error('start_time')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="end_time">Jam selesai</label>
                <input id="end_time" name="end_time" type="time" required
                       value="{{ old('end_time', $schedule->end_label ?? '') }}">
                @error('end_time')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="teacher">Guru pengajar <span class="field-help">(opsional)</span></label>
                <input id="teacher" name="teacher" type="text" maxlength="100"
                       value="{{ old('teacher', $schedule->teacher ?? '') }}"
                       placeholder="Contoh: Bu Sari">
                @error('teacher')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="room">Ruang <span class="field-help">(opsional)</span></label>
                <input id="room" name="room" type="text" maxlength="50"
                       value="{{ old('room', $schedule->room ?? '') }}"
                       placeholder="Contoh: Ruang 2">
                @error('room')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field field-full">
                <label for="note">Catatan <span class="field-help">(opsional)</span></label>
                <input id="note" name="note" type="text" maxlength="255"
                       value="{{ old('note', $schedule->note ?? '') }}"
                       placeholder="Contoh: Bawa buku latihan">
                @error('note')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('schedules.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan jadwal</button>
        </div>
    </form>
</div>