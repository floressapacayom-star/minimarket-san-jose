<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_caja_id')->constrained('sesiones_caja')->restrictOnDelete();
            $table->string('folio', 30)->unique();
            $table->string('estado', 12)->default('CONFIRMADA');
            $table->dateTime('fecha_at')->index();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('descuento_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->uuid('idempotencia')->unique();
            $table->char('huella_solicitud', 64);
            $table->timestamps();
        });

        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->string('sku_historico', 30);
            $table->string('nombre_historico', 150);
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('descuento', 12, 2)->default(0);
            $table->decimal('importe', 12, 2);
            $table->decimal('costo_total', 14, 4);
            $table->timestamps();
        });

        Schema::create('asignaciones_venta_lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detalle_venta_id')->constrained('detalle_ventas')->restrictOnDelete();
            $table->foreignId('lote_id')->constrained('lotes')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('costo_unitario', 12, 4);
            $table->decimal('importe_asignado', 12, 2);
            $table->timestamps();
        });

        Schema::create('pagos_venta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->restrictOnDelete();
            $table->string('metodo', 15);
            $table->decimal('monto_aplicado', 12, 2);
            $table->decimal('monto_recibido', 12, 2);
            $table->decimal('vuelto', 12, 2);
            $table->string('referencia', 80)->nullable();
            $table->timestamps();
        });

        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->foreignId('pago_venta_id')->nullable()->unique()->constrained('pagos_venta')->restrictOnDelete();
        });

        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->foreignId('asignacion_venta_lote_id')->nullable()->unique('mov_inv_asignacion_unique')
                ->constrained('asignaciones_venta_lote', 'id', 'mov_inv_asignacion_fk')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->dropForeign('mov_inv_asignacion_fk');
            $table->dropColumn('asignacion_venta_lote_id');
        });
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pago_venta_id');
        });
        Schema::dropIfExists('pagos_venta');
        Schema::dropIfExists('asignaciones_venta_lote');
        Schema::dropIfExists('detalle_ventas');
        Schema::dropIfExists('ventas');
    }
};
