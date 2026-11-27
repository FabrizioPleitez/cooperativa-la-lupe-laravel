@extends('layouts.app')

@section('content')
    <h4>Registrar Afiliado</h4>

    <form action="{{ route('afiliados.store') }}" method="POST" style="max-width: 500px;">
        @csrf

        <div class="mb-2">
            <label class="form-label">Código de Afiliado:</label>
            <input type="text" class="form-control" name="codigo_afiliado" value="{{ old('codigo_afiliado') }}" placeholder="Ej. AFI003" required>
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
            <label class="form-label">DNI:</label>
            <input type="text" class="form-control" name="dni" value="{{ old('dni') }}" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Teléfono:</label>
            <input type="text" class="form-control" name="telefono" value="{{ old('telefono') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Saldo Inicial (L.):</label>
            <input type="number" step="0.01" min="0" class="form-control" name="saldo_inicial" value="{{ old('saldo_inicial', '0.00') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('afiliados.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
