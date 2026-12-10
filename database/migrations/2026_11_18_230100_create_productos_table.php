<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('unidad_id')->constrained('unidades')->restrictOnDelete();
            $table->string('sku', 30)->unique();
            $table->string('codigo_barras', 50)->nullable()->unique();
            $table->string('nombre', 150)->index();
            $table->decimal('precio_venta', 12, 2);
            $table->unsignedInteger('stock_minimo')->default(0);
            $table->boolean('control_vencimiento')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};