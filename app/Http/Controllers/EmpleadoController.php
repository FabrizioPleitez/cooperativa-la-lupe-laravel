<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmpleadoController extends Controller
{
    public function index(): View
    {
        $empleados = Empleado::all();

        return view('empleados.index', compact('empleados'));
    }

    public function create(): View
    {
        return view('empleados.crear');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo_empleado' => ['required', 'string', 'max:20', 'unique:empleados,codigo_empleado'],
            'nombre' => ['required', 'string', 'max:50'],
            'apellido' => ['required', 'string', 'max:50'],
            'cargo' => ['required', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        Empleado::create($validated);

        return redirect()->route('empleados.index');
    }
}
