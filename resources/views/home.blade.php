@extends('layouts.app')

@section('content')
    <h4>Menú Principal</h4>
    <p class="text-muted">Seleccione una opción del sistema:</p>

    <div class="list-group mb-3" style="max-width: 450px;">
        <a href="{{ route('empleados.index') }}" class="list-group-item list-group-item-action">
            1. Control de Empleados
        </a>
        <a href="{{ route('afiliados.index') }}" class="list-group-item list-group-item-action">
            2. Control de Afiliados
        </a>
        <a href="{{ route('transacciones.deposito') }}" class="list-group-item list-group-item-action">
            3. Proceso A: Registrar Depósito
        </a>
        <a href="{{ route('transacciones.retiro') }}" class="list-group-item list-group-item-action">
            4. Proceso B: Registrar Retiro
        </a>
        <a href="{{ route('transacciones.historial') }}" class="list-group-item list-group-item-action">
            5. Historial de Transacciones
        </a>
    </div>
@endsection
