<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afiliado extends Model
{
    protected $table = 'afiliados';

    protected $primaryKey = 'id_afiliado';

    protected $fillable = [
        'codigo_afiliado',
        'nombre',
        'apellido',
        'dni',
        'telefono',
        'saldo_ahorros',
    ];

    protected $casts = [
        'saldo_ahorros' => 'decimal:2',
    ];
}
