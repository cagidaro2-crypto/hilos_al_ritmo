<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['diseno_id', 'ruta', 'orden'])]
class DisenoFoto extends Model
{
    protected $table = 'diseno_fotos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'orden' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Diseno, $this>
     */
    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class);
    }
}
