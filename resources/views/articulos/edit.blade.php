@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h1 class="mb-4">Formulario de artículo</h1>

    <ul>
        @foreach ($errors->all() as $error)
            <li class="text-danger">{{ $error }}</li>
        @endforeach
    </ul>

    <form action="{{ route('articulos.update', $articulo) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="idtitulo" class="@error('titulo') text-danger @enderror form-label">Título</label>
            <input value="{{ old('titulo', $articulo->titulo) }}" type="text" name="titulo" class="@error('titulo') is-invalid @enderror form-control" id="idtitulo" maxlength="100">
            @error('titulo')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="form-text">El título del artículo.</div>
        </div>

        <div class="mb-3">
            <label for="iddescripcion" class="@error('descripcion') text-danger @enderror form-label">Descripción</label>
            <textarea class="@error('descripcion') is-invalid @enderror form-control" name="descripcion" id="iddescripcion" rows="3">{{ old('descripcion', $articulo->descripcion) }}</textarea>
            @error('descripcion')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="form-text">La descripción detallada del artículo.</div>
        </div>

        <div class="mb-3">
            <label for="idprecio" class="@error('precio') text-danger @enderror form-label">Precio</label>
            <input value="{{ old('precio', $articulo->precio) }}" type="number" step="0.01" min="0" name="precio" class="@error('precio') is-invalid @enderror form-control" id="idprecio">
            @error('precio')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="form-text">El precio del artículo.</div>
        </div>

        <div class="mb-3">
            <label for="idlugar" class="@error('lugar_compra') text-danger @enderror form-label">Lugar de compra</label>
            <select class="@error('lugar_compra') is-invalid @enderror form-select" id="idlugar" name="lugar_compra">
                <option value=""></option>
                @foreach ($centroTuristicosLanzarote as $codigo => $lugar)
                    <option value="{{ $codigo }}" {{ old('lugar_compra', $articulo->lugar_compra) == $codigo ? 'selected' : '' }}>{{ $lugar }}</option>
                @endforeach
            </select>
            @error('lugar_compra')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="form-text">El lugar donde se compró el artículo.</div>
        </div>

        <button type="submit" class="btn btn-outline-primary">Enviar</button>
    </form>

    <a class="btn btn-outline-info mt-3" href="{{ route('articulos.index') }}">Volver</a>
</div>
@endsection