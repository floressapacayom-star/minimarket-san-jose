<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_caja_id')->constrained('sesiones_caja')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha_at');
            $table->string('concepto', 200);
            $table->decimal('importe', 12, 2);
            $table->uuid('idempotencia')->unique();
            $table->timestamps();
        });

        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->foreignId('gasto_id')->nullable()->unique()->constrained('gastos')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gasto_id');
        });
        Schema::dropIfExists('gastos');
    }
};
