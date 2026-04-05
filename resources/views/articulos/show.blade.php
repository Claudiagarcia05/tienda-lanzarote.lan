@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h1 class="mb-4">Ficha del artículo</h1>

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" class="form-control" value="{{ $articulo->titulo }}" disabled>
        <div class="form-text">El título del artículo.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea class="form-control" rows="3" disabled>{{ $articulo->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="text" class="form-control" value="{{ $articulo->precio_formateado }}" disabled>
        <div class="form-text">El precio del artículo.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Lugar de compra</label>
        <input type="text" class="form-control" value="{{ $centroTuristicosLanzarote[$articulo->lugar_compra] ?? $articulo->lugar_compra_nombre }}" disabled>
        <div class="form-text">El lugar donde se compró el artículo.</div>
    </div>

    @can('viewFechaCompra', $articulo)
        <div class="mb-3">
            <label class="form-label">Fecha de compra</label>
            <input type="text" class="form-control" value="{{ $articulo->fecha_compra_formateada }}" disabled>
            <div class="form-text">Fecha visible solo para administradores.</div>
        </div>
    @endcan

    @auth
        @if(Auth::user()->can('update', $articulo))
            <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-outline-primary">Editar</a>
        @endif

        @if(Auth::user()->can('delete', $articulo))
            <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar este artículo?')">Eliminar artículo</button>
            </form>
        @endif
    @endauth

    <a class="btn btn-outline-info mt-3" href="{{ route('articulos.index') }}">Volver</a>
</div>
@endsection