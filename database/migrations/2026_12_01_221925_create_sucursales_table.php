<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sucursales del restaurante.
 *
 * - Las mesas, los usuarios y los cortes de caja guardan su sucursal.
 * - Las órdenes y los pagos la toman de su mesa, así la API sigue funcionando sin cambios.
 * - Todo lo que ya existe se asigna a una "Sucursal principal", excepto los
 *   administradores, que quedan como administradores generales (sin sucursal).
 * - Las columnas nuevas aceptan NULL para que la API pueda seguir insertando registros.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sucursales', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100)->unique('sucursales_nombre');
            $table->string('direccion')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });

        $principalId = DB::table('sucursales')->insertGetId([
            'nombre' => 'Sucursal principal',
            'activa' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('mesas', function (Blueprint $table) {
            $table->unsignedInteger('sucursal_id')->nullable()->after('id');
            $table->foreign('sucursal_id', 'fk_mesas_sucursal')->references('id')->on('sucursales');
        });

        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedInteger('sucursal_id')->nullable()->after('rol_id');
            $table->foreign('sucursal_id', 'fk_usuarios_sucursal')->references('id')->on('sucursales');
        });

        Schema::table('cortes_caja', function (Blueprint $table) {
            $table->unsignedInteger('sucursal_id')->nullable()->after('usuario_id');
            $table->foreign('sucursal_id', 'fk_cortes_sucursal')->references('id')->on('sucursales');
        });

        DB::table('mesas')->update(['sucursal_id' => $principalId]);
        DB::table('cortes_caja')->update(['sucursal_id' => $principalId]);

        $rolAdministrador = DB::table('roles')->where('nombre', 'ADMINISTRADOR')->value('id');
        DB::table('usuarios')
            ->when($rolAdministrador, fn ($query) => $query->where('rol_id', '!=', $rolAdministrador))
            ->update(['sucursal_id' => $principalId]);

        // El número de mesa ahora se repite entre sucursales ("Mesa 1" en cada una).
        Schema::table('mesas', function (Blueprint $table) {
            $table->dropUnique('numero');
            $table->unique(['sucursal_id', 'numero'], 'mesas_sucursal_numero');
        });
    }

    public function down(): void
    {
        Schema::table('mesas', function (Blueprint $table) {
            $table->dropUnique('mesas_sucursal_numero');
            $table->unique('numero', 'numero');
            $table->dropForeign('fk_mesas_sucursal');
            $table->dropColumn('sucursal_id');
        });

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign('fk_usuarios_sucursal');
            $table->dropColumn('sucursal_id');
        });

        Schema::table('cortes_caja', function (Blueprint $table) {
            $table->dropForeign('fk_cortes_sucursal');
            $table->dropColumn('sucursal_id');
        });

        Schema::dropIfExists('sucursales');
    }
};
