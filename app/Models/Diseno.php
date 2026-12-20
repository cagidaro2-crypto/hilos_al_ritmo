<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use Database\Factories\DisenoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['codigo', 'nombre', 'categoria_diseno_id', 'descripcion', 'tecnica', 'precio_sugerido', 'estado'])]
class Diseno extends Model
{
    /** @use HasFactory<DisenoFactory> */
    use HasFactory;

    protected $table = 'disenos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio_sugerido' => 'decimal:2',
            'estado' => EstadoRegistro::class,
        ];
    }

    /**
     * @return BelongsTo<CategoriaDiseno, $this>
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaDiseno::class, 'categoria_diseno_id');
    }

    /**
     * @return HasMany<DisenoFoto, $this>
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(DisenoFoto::class)->orderBy('orden');
    }

    /**
     * @return HasMany<DisenoMaterial, $this>
     */
    public function materiales(): HasMany
    {
        return $this->hasMany(DisenoMaterial::class)->orderBy('orden');
    }

    /**
     * @return HasMany<Produccion, $this>
     */
    public function producciones(): HasMany
    {
        return $this->hasMany(Produccion::class);
    }

    /**
     * @return HasOne<ProductoTerminado, $this>
     */
    public function productoTerminado(): HasOne
    {
        return $this->hasOne(ProductoTerminado::class);
    }
}
