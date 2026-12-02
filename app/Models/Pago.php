<?php

namespace App\Models;

use Database\Factories\PagoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    /** @use HasFactory<PagoFactory> */
    use HasFactory;

    protected $table = 'pagos';

    // La tabla solo tiene fecha_hora, no created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'orden_id',
        'mesa_id',
        'mesero_id',
        'total',
        'metodo_pago',
        'monto_recibido',
        'cambio',
        'fecha_hora',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'monto_recibido' => 'decimal:2',
            'cambio' => 'decimal:2',
            'fecha_hora' => 'datetime',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class, 'orden_id');
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function mesero(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'mesero_id');
    }

    /**
     * Limita a los pagos de mesas de una sucursal. Con null no filtra.
     *
     * @param  Builder<Pago>  $query
     */
    public function scopeDeSucursal(Builder $query, ?int $sucursalId): void
    {
        $query->when($sucursalId !== null, fn (Builder $query) => $query->whereIn(
            'mesa_id',
            Mesa::select('id')->where('sucursal_id', $sucursalId),
        ));
    }
}
