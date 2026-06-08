@csrf
<label>
    Название
    <input type="text" name="name" value="{{ old('name', $business->name ?? '') }}" required>
</label>
<label>
    Адрес
    <input type="text" name="address" value="{{ old('address', $business->address ?? '') }}" required>
</label>
<label>
    Контактный телефон
    <input type="text" name="phone" value="{{ old('phone', $business->phone ?? '') }}" required>
</label>
<label>
    Контактный email
    <input type="email" name="contact_email" value="{{ old('contact_email', $business->contact_email ?? '') }}" required>
</label>
<label>
    Владелец (опционально)
    <input type="text" name="owner_name" value="{{ old('owner_name', $business->owner_name ?? '') }}">
</label>
<label>
    Описание
    <textarea name="description" rows="3">{{ old('description', $business->description ?? '') }}</textarea>
</label>
<button type="submit">{{ $submitLabel }}</button>
