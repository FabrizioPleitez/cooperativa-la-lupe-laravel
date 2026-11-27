<form action="{{ $action }}" method="POST" style="max-width: 500px;">
    @csrf

    <div class="mb-2">
        <label class="form-label">Empleado que atiende:</label>
        <select name="codigo_empleado" class="form-select" required>
            <option value="">-- Seleccionar Empleado --</option>
            @foreach ($empleados as $emp)
                <option value="{{ $emp->codigo_empleado }}" @selected(old('codigo_empleado') == $emp->codigo_empleado)>
                    {{ $emp->codigo_empleado }} - {{ $emp->nombre }} {{ $emp->apellido }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <label class="form-label">Afiliado:</label>
        <select name="id_afiliado" class="form-select" required>
            <option value="">-- Seleccionar Afiliado --</option>
            @foreach ($afiliados as $afi)
                <option value="{{ $afi->id_afiliado }}" @selected(old('id_afiliado', $idSeleccionado) == $afi->id_afiliado)>
                    {{ $afi->codigo_afiliado }} - {{ $afi->nombre }} {{ $afi->apellido }} (Saldo: L. {{ number_format($afi->saldo_ahorros, 2) }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <label class="form-label">{{ $labelFecha }}</label>
        <input type="date" name="fecha" class="form-control" value="{{ old('fecha', date('Y-m-d')) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">{{ $labelMonto }}</label>
        <input type="number" step="0.01" min="0.01" name="monto" class="form-control" value="{{ old('monto') }}" placeholder="0.00" required>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('home') }}" class="btn btn-secondary">Cancelar</a>
</form>
