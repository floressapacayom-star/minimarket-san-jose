<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha_at');
            $table->string('motivo', 250);
            $table->string('tipo', 15);
            $table->uuid('idempotencia')->unique();
            $table->timestamps();
        });

        Schema::create('detalle_ajustes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ajuste_id')->constrained('ajustes_inventario')->restrictOnDelete();
            $table->foreignId('lote_id')->constrained('lotes')->restrictOnDelete();
            $table->integer('cantidad_delta');
            $table->decimal('costo_unitario', 12, 4);
            $table->timestamps();
        });

        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->foreignId('detalle_ajuste_id')->nullable()->unique()
                ->constrained('detalle_ajustes', 'id', 'mov_inv_ajuste_fk')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->dropForeign('mov_inv_ajuste_fk');
            $table->dropColumn('detalle_ajuste_id');
        });
        Schema::dropIfExists('detalle_ajustes');
        Schema::dropIfExists('ajustes_inventario');
    }
};
