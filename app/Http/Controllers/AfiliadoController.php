<?php

namespace App\Http\Controllers;

use App\Models\Afiliado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AfiliadoController extends Controller
{
    public function index(): View
    {
        $afiliados = Afiliado::all();

        return view('afiliados.index', compact('afiliados'));
    }

    public function create(): View
    {
        return view('afiliados.crear');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo_afiliado' => ['required', 'string', 'max:20', 'unique:afiliados,codigo_afiliado'],
            'nombre' => ['required', 'string', 'max:50'],
            'apellido' => ['required', 'string', 'max:50'],
            'dni' => ['required', 'string', 'max:20'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'saldo_inicial' => ['required', 'numeric', 'min:0'],
        ]);

        Afiliado::create([
            'codigo_afiliado' => $validated['codigo_afiliado'],
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'dni' => $validated['dni'],
            'telefono' => $validated['telefono'] ?? null,
            'saldo_ahorros' => $validated['saldo_inicial'],
        ]);

        return redirect()->route('afiliados.index');
    }
}
