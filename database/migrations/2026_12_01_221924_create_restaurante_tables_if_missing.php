<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas del restaurante que originalmente crea la API (restaurant-api).
 *
 * En la base de datos real ya existen, así que esta migración no hace nada ahí.
 * Solo las crea cuando faltan (pruebas automatizadas o una instalación nueva),
 * replicando la estructura que usa la API.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nombre', 30)->unique('nombre');
            });
        }

        if (! Schema::hasTable('usuarios')) {
            Schema::create('usuarios', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nombre', 100);
                $table->string('usuario', 50)->unique('usuario');
                $table->string('password_hash');
                $table->unsignedInteger('rol_id')->index('idx_usuarios_rol');
                $table->boolean('activo')->default(true);
                $table->timestamps();

                $table->foreign('rol_id', 'fk_usuarios_rol')->references('id')->on('roles');
            });
        }

        if (! Schema::hasTable('categorias')) {
            Schema::create('categorias', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nombre', 50)->unique('categorias_nombre');
                $table->integer('orden')->default(0);
            });
        }

        if (! Schema::hasTable('productos')) {
            Schema::create('productos', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('categoria_id')->index('idx_productos_categoria');
                $table->string('nombre', 100);
                $table->decimal('precio', 10, 2);
                $table->enum('tipo', ['UNIDAD', 'PESO'])->default('UNIDAD');
                $table->string('unidad_medida', 20)->nullable();
                $table->boolean('activo')->default(true)->index('idx_productos_activo');
                $table->timestamps();

                $table->foreign('categoria_id', 'fk_productos_categoria')->references('id')->on('categorias');
            });
        }

        if (! Schema::hasTable('mesas')) {
            Schema::create('mesas', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('numero')->unique('numero');
                $table->integer('capacidad')->default(4);
                $table->decimal('pos_x', 5, 2)->nullable();
                $table->decimal('pos_y', 5, 2)->nullable();
                $table->enum('estado', ['DISPONIBLE', 'OCUPADA', 'CUENTA_SOLICITADA', 'PAGADA'])->default('DISPONIBLE')->index('idx_mesas_estado');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ordenes')) {
            Schema::create('ordenes', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('mesa_id')->index('idx_ordenes_mesa');
                $table->unsignedInteger('mesero_id')->index('idx_ordenes_mesero');
                $table->enum('estado', ['ABIERTA', 'EN_CONSUMO', 'CUENTA_SOLICITADA', 'PAGADA', 'CANCELADA'])->default('ABIERTA')->index('idx_ordenes_estado');
                $table->decimal('subtotal', 10, 2)->default(0);
                $table->decimal('total', 10, 2)->default(0);
                $table->string('observaciones')->nullable();
                $table->timestamps();

                $table->foreign('mesa_id', 'fk_ordenes_mesa')->references('id')->on('mesas');
                $table->foreign('mesero_id', 'fk_ordenes_mesero')->references('id')->on('usuarios');
            });
        }

        if (! Schema::hasTable('detalle_orden')) {
            Schema::create('detalle_orden', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('orden_id')->index('idx_detalle_orden');
                $table->unsignedInteger('producto_id')->index('idx_detalle_producto');
                $table->decimal('cantidad', 10, 2)->default(1);
                $table->decimal('precio_unitario', 10, 2);
                $table->decimal('subtotal', 10, 2);
                $table->string('observaciones')->nullable();
                $table->enum('estado_preparacion', ['PENDIENTE', 'PREPARANDO', 'LISTO', 'ENTREGADO'])->default('PENDIENTE');
                $table->string('persona_asignada', 50)->nullable();
                $table->timestamps();

                $table->foreign('orden_id', 'fk_detalle_orden')->references('id')->on('ordenes')->cascadeOnDelete();
                $table->foreign('producto_id', 'fk_detalle_producto')->references('id')->on('productos');
            });
        }

        if (! Schema::hasTable('pagos')) {
            Schema::create('pagos', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('orden_id')->index('idx_pagos_orden');
                $table->unsignedInteger('mesa_id');
                $table->unsignedInteger('mesero_id');
                $table->decimal('total', 10, 2);
                $table->enum('metodo_pago', ['EFECTIVO', 'TARJETA', 'TRANSFERENCIA'])->index('idx_pagos_metodo');
                $table->decimal('monto_recibido', 10, 2)->nullable();
                $table->decimal('cambio', 10, 2)->nullable();
                $table->timestamp('fecha_hora')->useCurrent()->index('idx_pagos_fecha');

                $table->foreign('orden_id', 'fk_pagos_orden')->references('id')->on('ordenes');
                $table->foreign('mesa_id', 'fk_pagos_mesa')->references('id')->on('mesas');
                $table->foreign('mesero_id', 'fk_pagos_mesero')->references('id')->on('usuarios');
            });
        }

        if (! Schema::hasTable('cortes_caja')) {
            Schema::create('cortes_caja', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('usuario_id');
                $table->date('fecha');
                $table->decimal('total_efectivo', 10, 2)->default(0);
                $table->decimal('total_tarjeta', 10, 2)->default(0);
                $table->decimal('total_transferencia', 10, 2)->default(0);
                $table->decimal('total_general', 10, 2)->default(0);
                $table->integer('numero_ventas')->default(0);
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('usuario_id', 'fk_corte_usuario')->references('id')->on('usuarios');
            });
        }
    }

    /**
     * No se borra nada: en la base real estas tablas pertenecen a la API.
     */
    public function down(): void
    {
        //
    }
};
