@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4>Lista de Empleados</h4>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary btn-sm">Nuevo Empleado</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Telefono</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($empleados as $emp)
                <tr>
                    <td>{{ $emp->codigo_empleado }}</td>
                    <td>{{ $emp->nombre }} {{ $emp->apellido }}</td>
                    <td>{{ $emp->cargo }}</td>
                    <td>{{ $emp->telefono }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No hay empleados registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
