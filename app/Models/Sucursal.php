<?php

namespace App\Models;

use Database\Factories\SucursalFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Sucursal del restaurante. Las órdenes y los pagos pertenecen a la sucursal
 * de su mesa; las mesas, los usuarios y los cortes de caja la guardan directo.
 */
class Sucursal extends Model
{
    /** @use HasFactory<SucursalFactory> */
    use HasFactory;

    protected $table = 'sucursales';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function mesas(): HasMany
    {
        return $this->hasMany(Mesa::class, 'sucursal_id');
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'sucursal_id');
    }

    public function cortes(): HasMany
    {
        return $this->hasMany(CorteCaja::class, 'sucursal_id');
    }

    /**
     * @param  Builder<Sucursal>  $query
     */
    public function scopeActivas(Builder $query): void
    {
        $query->where('activa', true);
    }
}
