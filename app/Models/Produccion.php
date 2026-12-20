<?php

namespace App\Models;

use App\Enums\EstadoOperacion;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['numero', 'diseno_id', 'user_id', 'fecha', 'cantidad', 'costo_materiales', 'costo_adicional', 'costo_unitario', 'estado', 'observaciones'])]
class Produccion extends Model
{
    protected $table = 'producciones';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'cantidad' => 'integer',
            'costo_materiales' => 'decimal:2',
            'costo_adicional' => 'decimal:2',
            'costo_unitario' => 'decimal:6',
            'estado' => EstadoOperacion::class,
        ];
    }

    /**
     * @return BelongsTo<Diseno, $this>
     */
    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<DetalleProduccion, $this>
     */
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleProduccion::class);
    }

    /**
     * @return MorphMany<MovimientoInventario, $this>
     */
    public function movimientosInventario(): MorphMany
    {
        return $this->morphMany(MovimientoInventario::class, 'origen');
    }

    /**
     * @return MorphMany<MovimientoProducto, $this>
     */
    public function movimientosProducto(): MorphMany
    {
        return $this->morphMany(MovimientoProducto::class, 'origen');
    }
}
