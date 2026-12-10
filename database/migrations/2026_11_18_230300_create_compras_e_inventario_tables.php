<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('referencia', 50);
            $table->string('estado', 12)->default('BORRADOR');
            $table->decimal('total', 12, 2);
            $table->dateTime('recepcion_at')->nullable();
            $table->uuid('idempotencia')->nullable()->unique();
            $table->string('observacion', 250)->nullable();
            $table->timestamps();
            $table->unique(['proveedor_id', 'referencia']);
        });

        Schema::create('detalle_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('costo_unitario', 12, 4);
            $table->string('codigo_lote', 50);
            $table->date('vencimiento')->nullable();
            $table->decimal('importe', 12, 2);
            $table->timestamps();
        });

        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('detalle_compra_id')->nullable()->unique()->constrained('detalle_compras')->restrictOnDelete();
            $table->string('codigo', 50);
            $table->date('vencimiento')->nullable();
            $table->dateTime('ingreso_at');
            $table->decimal('costo_unitario', 12, 4);
            $table->unsignedInteger('cantidad_disponible');
            $table->timestamps();
            $table->unique(['producto_id', 'codigo']);
        });

        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('lotes')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('detalle_compra_id')->nullable()->unique()->constrained('detalle_compras')->restrictOnDelete();
            $table->dateTime('fecha_at');
            $table->string('tipo', 20);
            $table->integer('cantidad_delta');
            $table->unsignedInteger('saldo_posterior');
            $table->decimal('costo_unitario', 12, 4);
            $table->timestamps();
            $table->index(['lote_id', 'fecha_at', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('lotes');
        Schema::dropIfExists('detalle_compras');
        Schema::dropIfExists('compras');
    }
};
