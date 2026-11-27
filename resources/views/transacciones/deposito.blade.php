@extends('layouts.app')

@section('content')
    <h4>Registrar Depósito (Proceso A)</h4>

    @include('transacciones._form', [
        'action' => route('transacciones.deposito.store'),
        'labelFecha' => 'Fecha de Depósito:',
        'labelMonto' => 'Cantidad del Depósito (L.):',
    ])
@endsection
