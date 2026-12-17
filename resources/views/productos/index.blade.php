{{-- T-09 (HU-04) y T-13 (HU-08) --}}
@extends('layouts.app')
@section('titulo', 'Menú')

@section('contenido')
    <div class="cabecera">
        <h1>Productos del menú</h1>
        <a href="{{ route('productos.create') }}" class="boton primario">+ Registrar producto</a>
    </div>

    <form method="GET" action="{{ route('productos.index') }}" class="buscador">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre o código…">
        <button type="submit" class="boton">Buscar</button>
        @if ($buscar !== '')
            <a href="{{ route('productos.index') }}" class="boton">Limpiar</a>
        @endif
    </form>

    <table class="tabla">
        <thead>
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th class="derecha">Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productos as $producto)
            <tr class="{{ $producto->activo ? '' : 'inactivo' }}">
                <td class="codigo">{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ \App\Models\Producto::CATEGORIAS[$producto->categoria] ?? $producto->categoria }}</td>
                <td class="derecha">{{ $producto->precio_bs }}</td>
                <td>
                    <span class="estado {{ $producto->activo ? 'si' : 'no' }}">
                        {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td class="acciones">
                    <a href="{{ route('productos.edit', $producto) }}" class="boton chico">Editar</a>
                    <form method="POST" action="{{ route('productos.estado', $producto) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="boton chico {{ $producto->activo ? 'peligro' : '' }}">
                            {{ $producto->activo ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="vacio">
                    {{ $buscar !== '' ? 'No hay productos que coincidan con «'.$buscar.'».' : 'Todavía no hay productos registrados.' }}
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if ($productos->hasPages())
        <div class="paginas">
            @if (! $productos->onFirstPage())
                <a href="{{ $productos->previousPageUrl() }}" class="boton chico">« Anterior</a>
            @endif
            <span>Página {{ $productos->currentPage() }} de {{ $productos->lastPage() }}</span>
            @if ($productos->hasMorePages())
                <a href="{{ $productos->nextPageUrl() }}" class="boton chico">Siguiente »</a>
            @endif
        </div>
    @endif
@endsection
