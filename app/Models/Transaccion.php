<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    protected $table = 'transacciones';

    protected $primaryKey = 'id_transaccion';

    protected $fillable = [
        'tipo',
        'codigo_empleado',
        'codigo_afiliado',
        'nombre_afiliado',
        'fecha',
        'monto',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
    ];
}
