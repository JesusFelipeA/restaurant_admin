<?php

namespace App\Models;

use Database\Factories\MesaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mesa extends Model
{
    /** @use HasFactory<MesaFactory> */
    use HasFactory;

    protected $table = 'mesas';

    protected $fillable = ['sucursal_id', 'numero', 'capacidad', 'estado'];

    protected function casts(): array
    {
        return [
            'sucursal_id' => 'integer',
        ];
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'mesa_id');
    }

    /**
     * La orden abierta más reciente de la mesa, si existe.
     */
    public function ordenActiva(): HasOne
    {
        return $this->hasOne(Orden::class, 'mesa_id')->ofMany(
            ['id' => 'max'],
            fn ($query) => $query->whereIn('estado', Orden::ESTADOS_ACTIVOS),
        );
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'mesa_id');
    }

    /**
     * Limita a las mesas de una sucursal. Con null no filtra (todas las sucursales).
     *
     * @param  Builder<Mesa>  $query
     */
    public function scopeDeSucursal(Builder $query, ?int $sucursalId): void
    {
        $query->when($sucursalId !== null, fn (Builder $query) => $query->where('sucursal_id', $sucursalId));
    }
}
