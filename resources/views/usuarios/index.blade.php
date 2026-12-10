@extends('layouts.app')
@section('title', 'Usuarios')
@section('page_title', 'Usuarios y permisos')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@php($propia = $editado && (int) $editado->id === (int) auth()->id())
<form class="card card-body mb-3" action="{{ $editado ? route('usuarios.update', $editado->id) : route('usuarios.store') }}" method="POST">
    @csrf
    @if ($editado)
        @method('PUT')
    @endif
    <h2 class="h5">{{ $editado ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
    <div class="row g-3 mb-3">
        <label class="col-md-6">Nombre
            <input name="name" class="form-control" maxlength="255" value="{{ old('name', $editado?->name) }}" required>
        </label>
        <label class="col-md-6">Correo electrónico
            <input name="email" class="form-control" type="email" maxlength="255" value="{{ old('email', $editado?->email) }}" required>
        </label>
        @if ($propia)
            <input name="role_id" type="hidden" value="{{ $editado->role_id }}">
            <input name="activo" type="hidden" value="1">
            <p class="col-12 mb-0">Tu cuenta mantiene el rol Administrador y el estado activo.</p>
        @else
            <label class="col-md-6">Rol
                <select name="role_id" class="form-select" required>
                    <option value="">Selecciona un rol</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}" @selected((string) old('role_id', $editado?->role_id) === (string) $rol->id)>{{ $rol->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="col-md-6">Estado
                <select name="activo" class="form-select" required>
                    <option value="1" @selected((string) old('activo', $editado?->activo ?? 1) === '1')>Activo</option>
                    <option value="0" @selected((string) old('activo', $editado?->activo ?? 1) === '0')>Inactivo</option>
                </select>
            </label>
        @endif
        <label class="col-md-6">Contraseña {{ $editado ? '(opcional)' : '' }}
            <input name="password" class="form-control" type="password" autocomplete="new-password" minlength="12" maxlength="72" @required(!$editado)>
        </label>
        <label class="col-md-6">Confirmar contraseña
            <input name="password_confirmation" class="form-control" type="password" autocomplete="new-password" @required(!$editado)>
        </label>
    </div>
    <div>
        <button class="btn btn-primary">Guardar usuario</button>
        @if ($editado)
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar edición</a>
        @endif
    </div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acción</th></tr></thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td><td>{{ $usuario->email }}</td><td>{{ $usuario->rol ?? 'Sin rol' }}</td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.index', ['editar' => $usuario->id]) }}">Editar</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $usuarios->links('pagination::bootstrap-5') }}
@endsection
