<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devoluciones', function (Blueprint $table) {
            $table->id();
            foreach (['venta_id' => 'ventas', 'sesion_caja_id' => 'sesiones_caja', 'usuario_id' => 'users'] as $campo => $tabla) {
                $table->foreignId($campo)->constrained($tabla)->restrictOnDelete();
            }
            $table->string('tipo', 12)->default('DEVOLUCION');
            $table->dateTime('fecha_at')->index();
            $table->string('motivo', 250);
            $table->decimal('total', 12, 2);
            $table->boolean('aceptacion_efectivo');
            $table->uuid('idempotencia')->unique();
            $table->char('huella_solicitud', 64);
            $table->timestamps();
        });
        Schema::create('detalle_devoluciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('devolucion_id')->constrained('devoluciones')->restrictOnDelete();
            $table->foreignId('asignacion_venta_lote_id')->constrained('asignaciones_venta_lote', 'id', 'det_dev_asignacion_fk')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->string('destino', 12);
            $table->decimal('importe', 12, 2);
            $table->decimal('costo', 14, 4);
            $table->timestamps();
            $table->unique(['devolucion_id', 'asignacion_venta_lote_id'], 'det_dev_asignacion_unique');
        });
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->foreignId('devolucion_id')->nullable()->unique()->constrained('devoluciones')->restrictOnDelete();
        });
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->foreignId('detalle_devolucion_id')->nullable()->unique('mov_inv_dev_unique')
                ->constrained('detalle_devoluciones', 'id', 'mov_inv_dev_fk')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->dropForeign('mov_inv_dev_fk');
            $table->dropColumn('detalle_devolucion_id');
        });
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->dropConstrainedForeignId('devolucion_id');
        });
        Schema::dropIfExists('detalle_devoluciones');
        Schema::dropIfExists('devoluciones');
    }
};
