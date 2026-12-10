<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 60);
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['codigo' => 'ADMINISTRADOR', 'nombre' => 'Administrador'],
            ['codigo' => 'CAJERO', 'nombre' => 'Cajero'],
            ['codigo' => 'ALMACENERO', 'nombre' => 'Almacenero'],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->constrained('roles')
                ->restrictOnDelete();

            $table->boolean('activo')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn('activo');
        });

        Schema::dropIfExists('roles');
    }
};