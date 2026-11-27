<?php

namespace App\Http\Controllers;

use App\Models\Afiliado;
use App\Models\Empleado;
use App\Models\Transaccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaccionController extends Controller
{
    public function deposito(Request $request): View
    {
        return view('transacciones.deposito', [
            'empleados' => Empleado::all(),
            'afiliados' => Afiliado::all(),
            'idSeleccionado' => $request->query('id_afiliado', ''),
        ]);
    }

    public function guardarDeposito(Request $request): RedirectResponse
    {
        return $this->procesarMovimiento($request, 'DEPOSITO');
    }

    public function retiro(Request $request): View
    {
        return view('transacciones.retiro', [
            'empleados' => Empleado::all(),
            'afiliados' => Afiliado::all(),
            'idSeleccionado' => $request->query('id_afiliado', ''),
        ]);
    }

    public function guardarRetiro(Request $request): RedirectResponse
    {
        return $this->procesarMovimiento($request, 'RETIRO');
    }

    public function historial(): View
    {
        $transacciones = Transaccion::orderByDesc('id_transaccion')->get();

        return view('transacciones.historial', compact('transacciones'));
    }

    /**
     * Registra un depósito o retiro actualizando el saldo del afiliado de forma atómica.
     */
    private function procesarMovimiento(Request $request, string $tipo): RedirectResponse
    {
        $validated = $request->validate([
            'codigo_empleado' => ['required', 'string', 'exists:empleados,codigo_empleado'],
            'id_afiliado' => ['required', 'integer', 'exists:afiliados,id_afiliado'],
            'fecha' => ['required', 'date'],
            'monto' => ['required', 'numeric', 'min:0.01'],
        ]);

        $error = DB::transaction(function () use ($validated, $tipo): ?string {
            $afiliado = Afiliado::where('id_afiliado', $validated['id_afiliado'])
                ->lockForUpdate()
                ->firstOrFail();

            $monto = (float) $validated['monto'];
            $saldoActual = (float) $afiliado->saldo_ahorros;

            if ($tipo === 'RETIRO' && $monto > $saldoActual) {
                return 'Saldo insuficiente para realizar el retiro.';
            }

            $afiliado->saldo_ahorros = $tipo === 'DEPOSITO'
                ? $saldoActual + $monto
                : $saldoActual - $monto;
            $afiliado->save();

            Transaccion::create([
                'tipo' => $tipo,
                'codigo_empleado' => $validated['codigo_empleado'],
                'codigo_afiliado' => $afiliado->codigo_afiliado,
                'nombre_afiliado' => $afiliado->nombre . ' ' . $afiliado->apellido,
                'fecha' => $validated['fecha'],
                'monto' => $monto,
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->withInput()->with('error', $error);
        }

        return redirect()->route('transacciones.historial');
    }
}
