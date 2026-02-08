@extends('layouts.app')

@section('content')
<h1 class="mb-4">Editar Artículo</h1>

<form action="{{ route('articulos.update', $articulo) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="titulo" class="form-label">Título *</label>
        <input type="text" class="form-control" id="titulo" name="titulo" 
               value="{{ old('titulo', $articulo->titulo) }}" required maxlength="100">
    </div>
    
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción *</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required>
            {{ old('descripcion', $articulo->descripcion) }}
        </textarea>
    </div>
    
    <div class="mb-3">
        <label for="precio" class="form-label">Precio (€) *</label>
        <input type="number" step="0.01" class="form-control" id="precio" name="precio" 
               value="{{ old('precio', $articulo->precio) }}" required min="0">
    </div>
    
    <div class="mb-3">
        <label for="lugar_compra" class="form-label">Lugar de Compra *</label>
        <select class="form-select" id="lugar_compra" name="lugar_compra" required>
            <option value="">Selecciona un lugar</option>
            @foreach($centroTuristicosLanzarote as $codigo => $lugar)
                <option value="{{ $codigo }}" 
                    {{ old('lugar_compra', $articulo->lugar_compra) == $codigo ? 'selected' : '' }}>
                    {{ $lugar }}
                </option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Actualizar Artículo</button>
    <a href="{{ route('articulos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection