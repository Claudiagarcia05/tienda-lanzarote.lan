@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2>{{ $articulo->titulo }}</h2>
        @if($articulo->user && $articulo->user->isAdmin())
            <span class="badge bg-danger">Creado por Administrador</span>
        @endif
    </div>
    <div class="card-body">
        <p><strong>Descripción:</strong> {{ $articulo->descripcion }}</p>
        <p><strong>Precio:</strong> {{ $articulo->precio_formateado }}</p>
        <p><strong>Lugar de Compra:</strong> {{ $centroTuristicosLanzarote[$articulo->lugar_compra] }}</p>
        
        @can('viewFechaCompra', $articulo)
        <p><strong>Fecha de Compra:</strong> {{ $articulo->fecha_compra_formateada }}</p>
        @endcan
        
        <p><strong>Propietario:</strong> 
            @if($articulo->user)
                {{ $articulo->user->name }}
                @if($articulo->user->isAdmin())
                    <span class="badge bg-danger">Admin</span>
                @endif
            @else
                <span class="text-muted">Sin propietario</span>
            @endif
        </p>
    </div>
    <div class="card-footer">
        @auth
            @if(Auth::user()->can('update', $articulo))
            <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-warning">Editar</a>
            @endif
            
            @if(Auth::user()->can('delete', $articulo))
            <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('¿Eliminar este artículo?')">Eliminar</button>
            </form>
            @endif
        @endauth
        <a href="{{ route('articulos.index') }}" class="btn btn-secondary">Volver al Listado</a>
    </div>
</div>
@endsection