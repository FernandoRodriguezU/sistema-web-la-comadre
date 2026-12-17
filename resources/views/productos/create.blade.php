{{-- T-10 (HU-05) --}}
@extends('layouts.app')
@section('titulo', 'Registrar producto')

@section('contenido')
    <h1>Registrar producto</h1>

    <form method="POST" action="{{ route('productos.store') }}" class="formulario" novalidate>
        @csrf
        @include('productos._campos')

        <label for="precio">Precio (Bs)</label>
        <input id="precio" name="precio" inputmode="decimal" value="{{ old('precio') }}" placeholder="Ej.: 15,00" required>
        @error('precio') <p class="error-campo">{{ $message }}</p> @enderror

        <div class="botones">
            <button type="submit" class="boton primario">Guardar</button>
            <a href="{{ route('productos.index') }}" class="boton">Cancelar</a>
        </div>
    </form>
@endsection
