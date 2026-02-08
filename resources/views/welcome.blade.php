@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="display-4">Bienvenido a la Tienda de Merchandising de Lanzarote</h1>
    <p class="lead">Descubre los mejores artículos de la isla</p>
    
    @auth
        @if(Auth::user()->isAdmin())
            <div class="alert alert-warning">
                <strong>Eres administrador</strong> - Tienes acceso completo al sistema
            </div>
        @endif
        <a href="{{ route('articulos.index') }}" class="btn btn-primary btn-lg">Ver Artículos</a>
    @else
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Acceso al Sistema</h5>
                        <p class="card-text">Para gestionar artículos, necesitas iniciar sesión o registrarte.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary">Iniciar Sesión</a>
                        <!-- <a href="{{ route('register') }}" class="btn btn-success">Registrarse</a> -->
                    </div>
                </div>
            </div>
        </div>
    @endauth
</div>
@endsection