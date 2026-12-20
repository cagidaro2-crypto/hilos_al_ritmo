<?php

namespace App\Models;

use App\Enums\UnidadMedida;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['compra_id', 'material_id', 'cantidad', 'unidad', 'cantidad_base', 'precio_unitario', 'subtotal'])]
class DetalleCompra extends Model
{
    protected $table = 'detalle_compras';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unidad' => UnidadMedida::class,
            'cantidad' => 'decimal:2',
            'cantidad_base' => 'decimal:2',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Compra, $this>
     */
    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class);
    }

    /**
     * @return BelongsTo<Material, $this>
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
