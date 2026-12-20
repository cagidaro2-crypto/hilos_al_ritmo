<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['diseno_id', 'material_id', 'orden', 'cantidad', 'medida'])]
class DisenoMaterial extends Model
{
    protected $table = 'diseno_materiales';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'orden' => 'integer',
            'cantidad' => 'integer',
            'medida' => 'decimal:2',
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
     * @return BelongsTo<Material, $this>
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Consumo de una manilla en unidad base: 3 hebras x 90 cm = 270.00 cm.
     */
    public function consumoPorManilla(): string
    {
        return bcmul((string) $this->cantidad, $this->medida, 2);
    }
}
