@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="row">
    <div class="col-12 text-center">
        <h1 class="display-4 mb-4">Bienvenido al Sistema de Gestión</h1>
        <p class="lead">Selecciona un módulo para comenzar:</p>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-box-seam display-1 text-primary"></i>
                <h3 class="card-title mt-3">Productos</h3>
                <p class="card-text">Gestión completa de productos (CRUD)</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Gestionar Productos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-tags display-1 text-success"></i>
                <h3 class="card-title mt-3">Categorías</h3>
                <p class="card-text">Registro y listado de categorías</p>
                <a href="{{ route('categories.index') }}" class="btn btn-success">Gestionar Categorías</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-people display-1 text-info"></i>
                <h3 class="card-title mt-3">Usuarios Internos</h3>
                <p class="card-text">Gestión de usuarios internos</p>
                <a href="{{ route('users-admin.index') }}" class="btn btn-info">Gestionar Usuarios</a>
            </div>
        </div>
    </div>
</div>
@endsection


