@extends('layouts.app')

@section('content')
    <h4>Registrar Retiro (Proceso B)</h4>

    @include('transacciones._form', [
        'action' => route('transacciones.retiro.store'),
        'labelFecha' => 'Fecha de Retiro:',
        'labelMonto' => 'Cantidad del Retiro (L.):',
    ])
@endsection
