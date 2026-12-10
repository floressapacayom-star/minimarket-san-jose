<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Mostrar una frase inspiradora');

Artisan::command('minimarket:usuario', function () {
    $nombre = trim((string) $this->ask('Nombre completo'));
    $correo = strtolower(trim((string) $this->ask('Correo electrónico')));

    $rol = $this->choice('Selecciona el rol', [
        'ADMINISTRADOR',
        'CAJERO',
        'ALMACENERO',
    ]);

    $password = $this->secret('Contraseña de al menos 12 caracteres');
    $confirmacion = $this->secret('Repite la contraseña');

    $validacion = Validator::make([
        'nombre' => $nombre,
        'correo' => $correo,
        'password' => $password,
    ], [
        'nombre' => ['required', 'string', 'max:255'],
        'correo' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'max:72'],
    ], [
        'nombre.required' => 'Ingresa el nombre completo.',
        'correo.required' => 'Ingresa el correo electrónico.',
        'correo.email' => 'Ingresa un correo electrónico válido.',
        'correo.unique' => 'Ese correo ya está registrado.',
        'password.required' => 'Ingresa la contraseña.',
        'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
        'password.max' => 'La contraseña supera el máximo permitido.',
    ]);

    if ($validacion->fails()) {
        foreach ($validacion->errors()->all() as $mensaje) {
            $this->error($mensaje);
        }

        return 1;
    }

    if ($password !== $confirmacion) {
        $this->error('Las contraseñas no coinciden.');

        return 1;
    }

    if (strlen($password) > 72) {
        $this->error('La contraseña no puede superar los 72 bytes.');

        return 1;
    }

    $roleId = DB::table('roles')
        ->where('codigo', $rol)
        ->value('id');

    if ($roleId === null) {
        $this->error('El rol no existe. Ejecuta primero php artisan migrate.');

        return 1;
    }

    $usuario = new User([
        'name' => $nombre,
        'email' => $correo,
        'password' => $password,
    ]);

    $usuario->role_id = $roleId;
    $usuario->activo = true;
    $usuario->save();

    $this->info("Cuenta creada correctamente: {$correo} ({$rol}).");

    return 0;
})->purpose('Crear una cuenta del Minimarket San José');
Artisan::command('minimarket:demo {--confirmar}', function () {
    if (!$this->option('confirmar')) {
        $this->error('Ejecuta con --confirmar solo en una base de demostración nueva.');
        return 1;
    }

    try {
        DB::transaction(function () {
            $rol = DB::table('roles')->where('codigo', 'ADMINISTRADOR')->lockForUpdate()->first();
            $administrador = User::where('role_id', $rol?->id)->where('activo', true)->orderBy('id')->first();
            if (!$administrador) {
                throw new RuntimeException('Crea primero un administrador con minimarket:usuario.');
            }

            foreach (['productos', 'categorias', 'unidades', 'proveedores', 'clientes', 'ventas', 'compras', 'lotes', 'sesiones_caja'] as $tabla) {
                if (DB::table($tabla)->exists()) {
                    throw new RuntimeException('La base contiene registros. La carga de demostración se canceló.');
                }
            }

            $ahora = now('UTC');
            $fechas = ['created_at' => $ahora, 'updated_at' => $ahora];
            $categoria = DB::table('categorias')->insertGetId($fechas + ['codigo' => 'ABAR', 'nombre' => 'Abarrotes']);
            $unidad = DB::table('unidades')->insertGetId($fechas + ['codigo' => 'UND', 'nombre' => 'Unidad']);
            DB::table('proveedores')->insert($fechas + [
                'tipo_documento' => 'OTRO', 'numero_documento' => 'PROV-DEMO-001', 'razon_social' => 'Distribuidora San José Demo',
            ]);
            DB::table('clientes')->insert($fechas + [
                'tipo_documento' => 'OTRO', 'numero_documento' => 'CLI-DEMO-001', 'nombre' => 'Cliente Demo',
            ]);

            foreach ([
                ['ARR-001', 'Arroz de 1 kg', '4.50', '3.20', 30, null],
                ['ACE-001', 'Aceite de 1 L', '9.00', '7.20', 20, null],
                ['LEC-001', 'Leche envasada', '4.00', '3.10', 24, now('America/Lima')->addDays(20)->toDateString()],
            ] as [$sku, $nombre, $precio, $costo, $cantidad, $vence]) {
                $producto = DB::table('productos')->insertGetId($fechas + [
                    'sku' => $sku, 'nombre' => $nombre, 'precio_venta' => $precio,
                    'categoria_id' => $categoria, 'unidad_id' => $unidad,
                    'stock_minimo' => 5, 'control_vencimiento' => $vence !== null,
                ]);
                app(\App\Services\InventarioInicial::class)->registrar($administrador->id, [
                    'producto_id' => $producto, 'codigo' => 'DEMO-'.$sku,
                    'vencimiento' => $vence, 'costo' => $costo, 'cantidad' => $cantidad,
                    'motivo' => 'Inventario inicial del escenario académico',
                ]);
            }
        });
    } catch (RuntimeException $error) {
        $this->error($error->getMessage());
        return 1;
    }
    $this->info('Escenario inicial cargado. Crea un cajero y ejecuta el recorrido del README.');
    return 0;
})->purpose('Cargar datos ficticios en una base de demostración nueva');
