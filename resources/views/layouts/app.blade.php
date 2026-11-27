<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cooperativa La LUPE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-3">
    <h3>Cooperativa La LUPE</h3>
    <ul class="nav border-bottom pb-2 mb-3">
        <li class="nav-item">
            <a class="nav-link ps-0" href="{{ route('home') }}">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('empleados.index') }}">Empleados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('afiliados.index') }}">Afiliados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('transacciones.deposito') }}">Depósitos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('transacciones.retiro') }}">Retiros</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('transacciones.historial') }}">Historial</a>
        </li>
    </ul>

    @if (session('error'))
        <div class="alert alert-danger py-2" style="max-width: 500px;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2" style="max-width: 500px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    <hr class="mt-4">
    <p class="text-muted"><small>Cooperativa La LUPE &copy; {{ date('Y') }}</small></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
