<?php

namespace Database\Seeders;

use App\Models\Afiliado;
use App\Models\Empleado;
use App\Models\Transaccion;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Empleado::insert([
            [
                'codigo_empleado' => 'EMP001',
                'nombre' => 'Carlos',
                'apellido' => 'Martínez',
                'cargo' => 'Cajero',
                'telefono' => '9855-1234',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo_empleado' => 'EMP002',
                'nombre' => 'Ana',
                'apellido' => 'González',
                'cargo' => 'Cajera',
                'telefono' => '9944-5678',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Afiliado::insert([
            [
                'codigo_afiliado' => 'AFI001',
                'nombre' => 'María',
                'apellido' => 'López',
                'dni' => '0801-1990-12345',
                'telefono' => '8877-6655',
                'saldo_ahorros' => 1250.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo_afiliado' => 'AFI002',
                'nombre' => 'Juan',
                'apellido' => 'Rodríguez',
                'dni' => '0501-1985-67890',
                'telefono' => '9533-2211',
                'saldo_ahorros' => 2400.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Transaccion::insert([
            [
                'tipo' => 'DEPOSITO',
                'codigo_empleado' => 'EMP001',
                'codigo_afiliado' => 'AFI001',
                'nombre_afiliado' => 'María López',
                'fecha' => '2026-05-01',
                'monto' => 500.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo' => 'RETIRO',
                'codigo_empleado' => 'EMP001',
                'codigo_afiliado' => 'AFI001',
                'nombre_afiliado' => 'María López',
                'fecha' => '2026-05-02',
                'monto' => 200.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
