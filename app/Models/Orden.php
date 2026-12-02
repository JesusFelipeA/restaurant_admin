<?php

namespace App\Models;

use Database\Factories\OrdenFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Orden extends Model
{
    /** @use HasFactory<OrdenFactory> */
    use HasFactory;

    protected $table = 'ordenes';

    /**
     * Estados en los que la orden sigue abierta en la mesa.
     *
     * @var list<string>
     */
    public const ESTADOS_ACTIVOS = ['ABIERTA', 'EN_CONSUMO', 'CUENTA_SOLICITADA'];

    protected $fillable = [
        'mesa_id',
        'mesero_id',
        'estado',
        'subtotal',
        'total',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function mesero(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'mesero_id');
    }

    public function detalle(): HasMany
    {
        return $this->hasMany(DetalleOrden::class, 'orden_id');
    }

    public function pago(): HasOne
    {
        return $this->hasOne(Pago::class, 'orden_id');
    }

    /**
     * Limita a las órdenes cuyas mesas son de una sucursal. Con null no filtra.
     *
     * @param  Builder<Orden>  $query
     */
    public function scopeDeSucursal(Builder $query, ?int $sucursalId): void
    {
        $query->when($sucursalId !== null, fn (Builder $query) => $query->whereIn(
            'mesa_id',
            Mesa::select('id')->where('sucursal_id', $sucursalId),
        ));
    }

    public function estaActiva(): bool
    {
        return in_array($this->estado, self::ESTADOS_ACTIVOS, true);
    }

    /**
     * Recalcula subtotal y total a partir de los productos de la orden.
     */
    public function recalcularTotales(): void
    {
        $subtotal = round((float) $this->detalle()->sum('subtotal'), 2);

        $this->forceFill(['subtotal' => $subtotal, 'total' => $subtotal])->save();
    }
}
