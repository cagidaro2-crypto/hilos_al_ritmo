<?php

namespace App\Models;

use App\Enums\TipoMovimiento;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['producto_terminado_id', 'user_id', 'tipo', 'cantidad', 'saldo_anterior', 'saldo_nuevo', 'costo_unitario', 'observaciones', 'fecha'])]
class MovimientoProducto extends Model
{
    protected $table = 'movimientos_productos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoMovimiento::class,
            'cantidad' => 'integer',
            'saldo_anterior' => 'integer',
            'saldo_nuevo' => 'integer',
            'costo_unitario' => 'decimal:6',
            'fecha' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ProductoTerminado, $this>
     */
    public function productoTerminado(): BelongsTo
    {
        return $this->belongsTo(ProductoTerminado::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function origen(): MorphTo
    {
        return $this->morphTo();
    }
}
