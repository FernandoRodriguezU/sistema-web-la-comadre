{{-- Campos comunes de nombre y categoria --}}
<label for="nombre">Nombre</label>
<input id="nombre" name="nombre" maxlength="100" value="{{ old('nombre', $producto->nombre ?? '') }}" required>
@error('nombre') <p class="error-campo">{{ $message }}</p> @enderror

<label for="categoria">Categoría</label>
<select id="categoria" name="categoria" required>
    <option value="">Seleccione…</option>
    @foreach ($categorias as $valor => $texto)
        <option value="{{ $valor }}" @selected(old('categoria', $producto->categoria ?? '') === $valor)>{{ $texto }}</option>
    @endforeach
</select>
@error('categoria') <p class="error-campo">{{ $message }}</p> @enderror
