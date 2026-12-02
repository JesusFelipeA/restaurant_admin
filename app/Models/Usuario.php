<?php

namespace App\Models;

use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'usuario',
        'password_hash',
        'rol_id',
        'sucursal_id',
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
            'sucursal_id' => 'integer',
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

    /**
     * Sucursal donde trabaja. Un administrador sin sucursal es administrador general.
     */
    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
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

    /**
     * Administrador sin sucursal asignada: ve y administra todas las sucursales.
     */
    public function esAdministradorGeneral(): bool
    {
        return $this->esAdministrador() && $this->sucursal_id === null;
    }

    /**
     * Si su sucursal está activa. El personal de una sucursal desactivada no puede entrar.
     */
    public function trabajaEnSucursalActiva(): bool
    {
        return $this->sucursal_id === null || (bool) $this->sucursal?->activa;
    }

    /**
     * Si el usuario puede ver u operar registros de una sucursal.
     * Un usuario sin sucursal (administrador general) puede operar en todas.
     */
    public function puedeOperarEnSucursal(?int $sucursalId): bool
    {
        return $this->sucursal_id === null || $this->sucursal_id === $sucursalId;
    }
}
