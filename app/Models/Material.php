<?php

namespace App\Models;

use App\Enums\EstadoInventario;
use App\Enums\UnidadBase;
use App\Enums\UnidadMedida;
use App\Support\Formato;
use Database\Factories\MaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'categoria_id', 'color_id', 'tipo_accesorio_id', 'proveedor_id', 'descripcion', 'unidad_base', 'cm_por_rollo', 'stock_minimo', 'precio_compra', 'unidad_compra', 'foto'])]
class Material extends Model
{
    /** @use HasFactory<MaterialFactory> */
    use HasFactory;

    protected $table = 'materiales';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unidad_base' => UnidadBase::class,
            'unidad_compra' => UnidadMedida::class,
            'cm_por_rollo' => 'decimal:2',
            'existencia' => 'decimal:2',
            'stock_minimo' => 'decimal:2',
            'precio_compra' => 'decimal:2',
            'costo_promedio' => 'decimal:6',
        ];
    }

    /**
     * @param  Builder<Material>  $query
     */
    #[Scope]
    protected function conEstado(Builder $query, EstadoInventario $estado): void
    {
        match ($estado) {
            EstadoInventario::Agotado => $query->where('existencia', '<=', 0),
            EstadoInventario::Bajo => $query->where('existencia', '>', 0)->whereColumn('existencia', '<=', 'stock_minimo'),
            EstadoInventario::Disponible => $query->where('existencia', '>', 0)->whereColumn('existencia', '>', 'stock_minimo'),
        };
    }

    public function estadoInventario(): EstadoInventario
    {
        return match (true) {
            bccomp($this->existencia, '0', 2) <= 0 => EstadoInventario::Agotado,
            bccomp($this->existencia, $this->stock_minimo, 2) <= 0 => EstadoInventario::Bajo,
            default => EstadoInventario::Disponible,
        };
    }

    /**
     * Cantidad en unidad base con su equivalencia en metros: 557 cm (5,57 m).
     */
    public function conUnidad(string $cantidad): string
    {
        if ($this->unidad_base === UnidadBase::Unidad) {
            return Formato::numero($cantidad).' und';
        }

        $metros = abs((float) $cantidad) >= 100 ? ' ('.Formato::numero(bcdiv($cantidad, '100', 4)).' m)' : '';

        return Formato::numero($cantidad).' cm'.$metros;
    }

    /**
     * @return HasMany<DetalleCompra, $this>
     */
    public function detallesCompra(): HasMany
    {
        return $this->hasMany(DetalleCompra::class);
    }

    /**
     * @return HasMany<DisenoMaterial, $this>
     */
    public function disenos(): HasMany
    {
        return $this->hasMany(DisenoMaterial::class);
    }

    /**
     * @return BelongsTo<Categoria, $this>
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * @return BelongsTo<Color, $this>
     */
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    /**
     * @return BelongsTo<TipoAccesorio, $this>
     */
    public function tipoAccesorio(): BelongsTo
    {
        return $this->belongsTo(TipoAccesorio::class);
    }

    /**
     * @return BelongsTo<Proveedor, $this>
     */
    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    /**
     * @return HasMany<MovimientoInventario, $this>
     */
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }
}
