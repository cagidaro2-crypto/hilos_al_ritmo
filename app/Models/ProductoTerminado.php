<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use Database\Factories\ProductoTerminadoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['codigo', 'diseno_id', 'precio_venta', 'estado'])]
class ProductoTerminado extends Model
{
    /** @use HasFactory<ProductoTerminadoFactory> */
    use HasFactory;

    protected $table = 'productos_terminados';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'existencia' => 'integer',
            'costo_promedio' => 'decimal:6',
            'precio_venta' => 'decimal:2',
            'estado' => EstadoRegistro::class,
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
     * @return HasMany<MovimientoProducto, $this>
     */
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoProducto::class);
    }

    /**
     * @return HasMany<DetalleVenta, $this>
     */
    public function detallesVenta(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }
}
