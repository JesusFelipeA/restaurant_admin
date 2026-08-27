<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    protected $table = 'mesas';

    protected $fillable = ['numero', 'capacidad', 'estado'];

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'mesa_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'mesa_id');
    }
}
