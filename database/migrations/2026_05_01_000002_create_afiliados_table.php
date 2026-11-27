<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('afiliados', function (Blueprint $table): void {
            $table->id('id_afiliado');
            $table->string('codigo_afiliado', 20)->unique();
            $table->string('nombre', 50);
            $table->string('apellido', 50);
            $table->string('dni', 20);
            $table->string('telefono', 20)->nullable();
            $table->decimal('saldo_ahorros', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('afiliados');
    }
};
