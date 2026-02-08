@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Listado de Artículos</h1>
    @auth
    <a href="{{ route('articulos.create') }}" class="btn btn-success">Nuevo Artículo</a>
    @endauth
</div>


<table class="table table-striped">
    <thead>
        <tr>
            <th>Título</th>
            <th>Precio</th>
            <th>Lugar de Compra</th>
            @can('viewFechaCompra', App\Models\Articulo::class)
            <th>Fecha de Compra</th>
            @endcan
            <th>Propietario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($articulos as $articulo)
        <tr>
            <td>{{ $articulo->titulo }}</td>
            <td>{{ $articulo->precio_formateado }}</td>
            <td>{{ $articulo->lugar_compra_nombre }}</td>
            
            @can('viewFechaCompra', $articulo)
            <td>{{ $articulo->fecha_compra_formateada }}</td>
            @endcan
            
            <td>
                @if($articulo->user)
                    {{ $articulo->user->name }}
                    @if($articulo->user->isAdmin())
                        <span class="badge bg-danger">Admin</span>
                    @endif
                @else
                    <span class="text-muted">Sin propietario</span>
                @endif
            </td>
            
            <td>
                <a href="{{ route('articulos.show', $articulo) }}" class="btn btn-info btn-sm">Ver</a>
                
                @auth
                    @if(Auth::user()->can('update', $articulo))
                    <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-warning btn-sm">Editar</a>
                    @endif
                    
                    @if(Auth::user()->can('delete', $articulo))
                    <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('¿Eliminar este artículo?')">Eliminar</button>
                    </form>
                    @endif
                @endauth
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No hay artículos disponibles</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection