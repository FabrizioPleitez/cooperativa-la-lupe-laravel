@extends('layouts.app')

@section('content')
    <h4>Registrar Empleado</h4>

    <form action="{{ route('empleados.store') }}" method="POST" style="max-width: 500px;">
        @csrf

        <div class="mb-2">
            <label class="form-label">Código de Empleado:</label>
            <input type="text" class="form-control" name="codigo_empleado" value="{{ old('codigo_empleado') }}" placeholder="Ej. EMP003" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Nombres:</label>
            <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Apellidos:</label>
            <input type="text" class="form-control" name="apellido" value="{{ old('apellido') }}" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Cargo:</label>
            <input type="text" class="form-control" name="cargo" value="{{ old('cargo') }}" placeholder="Ej. Cajero" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono:</label>
            <input type="text" class="form-control" name="telefono" value="{{ old('telefono') }}">
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
