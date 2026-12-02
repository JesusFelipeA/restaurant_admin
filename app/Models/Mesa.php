<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mesa extends Model
{
    protected $table = 'mesas';

    protected $fillable = ['numero', 'capacidad', 'estado'];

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
}
