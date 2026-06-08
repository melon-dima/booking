@csrf
<label>
    Организация
    <select name="business_id" required>
        <option value="">Выберите организацию</option>
        @foreach ($businesses as $business)
            <option value="{{ $business->id }}" @selected((string) old('business_id', $specialist->business_id ?? '') === (string) $business->id)>
                {{ $business->name }}
            </option>
        @endforeach
    </select>
</label>
<label>
    Имя сотрудника
    <input type="text" name="name" value="{{ old('name', $specialist->name ?? '') }}" required>
</label>
<label>
    Специализация
    <input type="text" name="profession" value="{{ old('profession', $specialist->profession ?? '') }}" required>
</label>
<label>
    Интервал записи (минут)
    <input type="number" min="10" max="240" name="appointment_interval_minutes" value="{{ old('appointment_interval_minutes', $specialist->appointment_interval_minutes ?? 60) }}" required>
</label>
<button type="submit">{{ $submitLabel }}</button>
