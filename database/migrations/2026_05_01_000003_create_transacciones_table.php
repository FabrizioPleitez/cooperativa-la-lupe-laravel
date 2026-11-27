<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transacciones', function (Blueprint $table): void {
            $table->id('id_transaccion');
            $table->string('tipo', 20);
            $table->string('codigo_empleado', 20);
            $table->string('codigo_afiliado', 20);
            $table->string('nombre_afiliado', 100);
            $table->date('fecha');
            $table->decimal('monto', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};
