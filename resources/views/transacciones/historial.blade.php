@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4>Historial de Transacciones</h4>
        <div>
            <a href="{{ route('transacciones.deposito') }}" class="btn btn-primary btn-sm">Nuevo Deposito</a>
            <a href="{{ route('transacciones.retiro') }}" class="btn btn-secondary btn-sm">Nuevo Retiro</a>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Cod. Empleado</th>
                <th>Cod. Afiliado</th>
                <th>Nombre Afiliado</th>
                <th>Fecha</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transacciones as $tx)
                <tr>
                    <td>{{ $tx->id_transaccion }}</td>
                    <td>{{ $tx->tipo }}</td>
                    <td>{{ $tx->codigo_empleado }}</td>
                    <td>{{ $tx->codigo_afiliado }}</td>
                    <td>{{ $tx->nombre_afiliado }}</td>
                    <td>{{ $tx->fecha->format('d/m/Y') }}</td>
                    <td>L. {{ number_format($tx->monto, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No hay movimientos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
