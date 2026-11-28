<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plan extends Model
{
    protected $table = 'plan';
    protected $primaryKey = 'codigo_plan';
    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'precio',
        'cupos',
        'estado',
        'disponibilidad',
        'observacion',
        'recomendacion',
        'id_documento',
        'id_tipo_plan',
    ];

    protected function casts(): array
    {
        return [
            'disponibilidad' => 'boolean',
            'precio' => 'decimal:2',
        ];
    }

    public function tipoPlan(): BelongsTo
    {
        return $this->belongsTo(TipoPlan::class, 'id_tipo_plan', 'id_tipo_plan');
    }
}
