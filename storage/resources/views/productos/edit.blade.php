{{-- T-11 (HU-06) y T-12 (HU-07) --}}
@extends('layouts.app')
@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar «{{ $producto->nombre }}»</h1>

    <div class="dos-columnas">
        <form method="POST" action="{{ route('productos.update', $producto) }}" class="formulario" novalidate>
            @csrf
            @method('PUT')
            <h2>Nombre y categoría</h2>
            @include('productos._campos')
            <div class="botones">
                <button type="submit" class="boton primario">Guardar datos</button>
            </div>
        </form>

        <form method="POST" action="{{ route('productos.precio', $producto) }}" class="formulario" novalidate>
            @csrf
            @method('PATCH')
            <h2>Precio</h2>
            <p>Precio actual: <strong>{{ $producto->precio_bs }}</strong></p>
            <label for="precio">Nuevo precio (Bs)</label>
            <input id="precio" name="precio" inputmode="decimal" value="{{ old('precio') }}" placeholder="Ej.: 17,00" required>
            @error('precio') <p class="error-campo">{{ $message }}</p> @enderror
            <p class="nota">Los pedidos nuevos usarán este precio. Las ventas anteriores conservan el precio cobrado.</p>
            <div class="botones">
                <button type="submit" class="boton primario">Actualizar precio</button>
            </div>
        </form>
    </div>

    <a href="{{ route('productos.index') }}" class="boton">Volver a la lista</a>
@endsection
