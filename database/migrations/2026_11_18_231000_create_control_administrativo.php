<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizaciones_descuento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('administrador_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('cajero_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('detalle_venta_id')->nullable()->unique()->constrained('detalle_ventas')->restrictOnDelete();
            $table->decimal('importe', 12, 2);
            $table->string('motivo', 250);
            $table->dateTime('expira_at');
            $table->timestamps();
            $table->index(['cajero_id', 'expira_at']);
        });

        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('accion', 60);
            $table->string('entidad', 60);
            $table->unsignedBigInteger('entidad_id');
            $table->dateTime('fecha_at')->index();
        });

        Schema::create('configuraciones', function (Blueprint $table) {
            $table->string('clave', 60)->primary();
            $table->string('valor', 250);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
        Schema::dropIfExists('auditorias');
        Schema::dropIfExists('autorizaciones_descuento');
    }
};
