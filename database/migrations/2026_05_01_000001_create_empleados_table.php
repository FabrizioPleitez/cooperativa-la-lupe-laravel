<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table): void {
            $table->id('id_empleado');
            $table->string('codigo_empleado', 20)->unique();
            $table->string('nombre', 50);
            $table->string('apellido', 50);
            $table->string('cargo', 50);
            $table->string('telefono', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
