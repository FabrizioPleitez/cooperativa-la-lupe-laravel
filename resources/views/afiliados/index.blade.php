@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4>Lista de Afiliados</h4>
        <a href="{{ route('afiliados.create') }}" class="btn btn-primary btn-sm">Nuevo Afiliado</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Telefono</th>
                <th>Saldo Ahorros</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($afiliados as $afi)
                <tr>
                    <td>{{ $afi->codigo_afiliado }}</td>
                    <td>{{ $afi->nombre }} {{ $afi->apellido }}</td>
                    <td>{{ $afi->dni }}</td>
                    <td>{{ $afi->telefono }}</td>
                    <td>L. {{ number_format($afi->saldo_ahorros, 2) }}</td>
                    <td>
                        <a href="{{ route('transacciones.deposito', ['id_afiliado' => $afi->id_afiliado]) }}">Depositar</a> |
                        <a href="{{ route('transacciones.retiro', ['id_afiliado' => $afi->id_afiliado]) }}">Retirar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay afiliados registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
