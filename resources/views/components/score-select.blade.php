@props(['selected' => null])

{{-- Lista de notas de 0,5 a 5 estrelas (guardadas no banco como 1 a 10) --}}
<select name="score" required>
    <option value="" disabled @selected(! $selected)>Nota</option>
    @foreach (range(10, 1) as $value)
        <option value="{{ $value }}" @selected((int) $selected === $value)>
            {{ number_format($value / 2, 1, ',', '') }} ★
        </option>
    @endforeach
</select>
