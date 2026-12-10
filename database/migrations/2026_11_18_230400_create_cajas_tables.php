<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 60);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('sesiones_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('estado', 12);
            $table->dateTime('apertura_at');
            $table->dateTime('cierre_at')->nullable();
            $table->decimal('fondo_inicial', 12, 2);
            $table->decimal('efectivo_esperado', 12, 2)->nullable();
            $table->decimal('efectivo_declarado', 12, 2)->nullable();
            $table->decimal('diferencia', 12, 2)->nullable();
            $table->string('observacion', 250)->nullable();
            $table->unsignedBigInteger('caja_abierta_key')->nullable()
                ->storedAs("CASE WHEN estado = 'ABIERTA' THEN caja_id ELSE NULL END")->unique();
            $table->unsignedBigInteger('usuario_abierto_key')->nullable()
                ->storedAs("CASE WHEN estado = 'ABIERTA' THEN usuario_id ELSE NULL END")->unique();
            $table->timestamps();
        });

        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_caja_id')->constrained('sesiones_caja')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha_at');
            $table->string('tipo', 15);
            $table->decimal('importe_delta', 12, 2);
            $table->timestamps();
        });

        DB::table('cajas')->insert([
            'codigo' => 'CAJA-01',
            'nombre' => 'Caja 01',
            'created_at' => now('UTC'),
            'updated_at' => now('UTC'),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
        Schema::dropIfExists('sesiones_caja');
        Schema::dropIfExists('cajas');
    }
};
