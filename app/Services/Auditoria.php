<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Auditoria
{
    public static function registrar(int $usuario, string $accion, string $entidad, int $id): void
    {
        DB::table('auditorias')->insert([
            'usuario_id' => $usuario,
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $id,
            'fecha_at' => now('UTC'),
        ]);
    }
}
