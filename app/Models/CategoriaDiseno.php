<?php

namespace App\Models;

use Database\Factories\CategoriaDisenoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class CategoriaDiseno extends Model
{
    /** @use HasFactory<CategoriaDisenoFactory> */
    use HasFactory;

    protected $table = 'categorias_diseno';

    /**
     * @return HasMany<Diseno, $this>
     */
    public function disenos(): HasMany
    {
        return $this->hasMany(Diseno::class);
    }
}
