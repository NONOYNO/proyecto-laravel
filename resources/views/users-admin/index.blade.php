@extends('layouts.app')

@section('title', 'Usuarios Internos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestión de Usuarios Internos</h1>
    <a href="{{ route('users-admin.create') }}" class="btn btn-info">
        <i class="bi bi-person-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Fecha de Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td><strong>{{ $user->nombre }}</strong></td>
                            <td>{{ $user->correo }}</td>
                            <td>
                                <span class="badge bg-{{ $user->rol == 'Administrador' ? 'danger' : ($user->rol == 'Editor' ? 'warning' : 'info') }}">
                                    {{ $user->rol }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay usuarios internos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection


