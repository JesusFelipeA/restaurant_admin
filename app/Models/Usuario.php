<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario compartido con la app móvil (tabla `usuarios`, creada y
 * poblada originalmente por restaurant-api). Laravel solo la lee/edita,
 * nunca la migra desde cero.
 *
 * El hash de contraseña usa bcrypt tanto aquí como en Node (bcrypt),
 * por lo que son compatibles entre ambos sistemas.
 */
class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'usuario',
        'password_hash',
        'rol_id',
        'activo',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    /**
     * Laravel busca la contraseña en la columna "password" por defecto.
     * Aquí la columna real se llama "password_hash".
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'mesero_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'mesero_id');
    }

    /**
     * Roles que pueden usar la vista de meseros (tomar órdenes y cobrar).
     *
     * @var list<string>
     */
    public const ROLES_ATENCION_MESAS = ['MESERO', 'DESPACHADOR', 'CAJERO', 'ADMINISTRADOR'];

    public function esAdministrador(): bool
    {
        return $this->rol?->nombre === 'ADMINISTRADOR';
    }

    public function puedeAtenderMesas(): bool
    {
        return in_array($this->rol?->nombre, self::ROLES_ATENCION_MESAS, true);
    }
}
