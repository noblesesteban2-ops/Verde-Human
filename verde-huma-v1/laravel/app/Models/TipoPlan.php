<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoPlan extends Model
{
    protected $table = 'tipo_plan';

    protected $primaryKey = 'id_tipo_plan';

    public $timestamps = false;

    public function planes(): HasMany
    {
        return $this->hasMany(Plan::class, 'id_tipo_plan', 'id_tipo_plan');
    }
}
