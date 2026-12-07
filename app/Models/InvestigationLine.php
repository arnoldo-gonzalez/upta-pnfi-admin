<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'eje_tematico_id'])]
class InvestigationLine extends Model
{
    protected $table = 'lineas_investigacion';

    use HasFactory;

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'linea_investigacion_id');
    }

    public function thematicAxis() { 
        return $this->belongsTo(ThematicAxis::class, 'eje_tematico_id'); 
    }
}
