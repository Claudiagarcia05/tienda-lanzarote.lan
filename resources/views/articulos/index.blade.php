@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Listado de artículos</h1>

        @auth
            <a href="{{ route('articulos.create') }}" class="btn btn-outline-success">Dar de alta artículo</a>
        @endauth
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Precio</th>
                    <th>Lugar de compra</th>
                    @can('viewFechaCompra', App\Models\Articulo::class)
                        <th>Fecha de compra</th>
                    @endcan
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
                            <a href="{{ route('articulos.show', $articulo) }}" class="btn btn-outline-info btn-sm">Ver</a>

                            @auth
                                @if(Auth::user()->can('update', $articulo))
                                    <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                                @endif

                                @if(Auth::user()->can('delete', $articulo))
                                    <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar este artículo?')">Eliminar</button>
                                    </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay artículos disponibles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection