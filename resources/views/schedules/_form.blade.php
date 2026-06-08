@csrf
<label>
    Действует с
    <input type="date" name="starts_on" value="{{ old('starts_on', now()->toDateString()) }}" required>
</label>
<label>
    Действует до (необязательно)
    <input type="date" name="ends_on" value="{{ old('ends_on') }}">
</label>

<div class="week-grid">
    @foreach ($weekDays as $dayIndex => $dayLabel)
        <div class="day-row">
            <label class="checkbox">
                <input type="checkbox" name="active[{{ $dayIndex }}]" {{ old("active.$dayIndex", true) ? 'checked' : '' }}>
                <span>{{ $dayLabel }}</span>
            </label>
            <input type="time" name="start[{{ $dayIndex }}]" value="{{ old("start.$dayIndex", '09:00') }}" required>
            <input type="time" name="end[{{ $dayIndex }}]" value="{{ old("end.$dayIndex", '18:00') }}" required>
        </div>
    @endforeach
</div>

<button type="submit">{{ $submitLabel }}</button>
