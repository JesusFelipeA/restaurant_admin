<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorteCaja extends Model
{
    protected $table = 'cortes_caja';

    const UPDATED_AT = null;

    protected $fillable = [
        'usuario_id',
        'sucursal_id',
        'fecha',
        'total_efectivo',
        'total_tarjeta',
        'total_transferencia',
        'total_general',
        'numero_ventas',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'sucursal_id' => 'integer',
            'total_efectivo' => 'decimal:2',
            'total_tarjeta' => 'decimal:2',
            'total_transferencia' => 'decimal:2',
            'total_general' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
}
