<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class EvaluationStage extends Model
{
    protected $table = 'etapas_evaluacion';

    use HasFactory;

    public function evaluations(): HasMany
    {
        return $this->hasMany(ProjectEvaluation::class, 'etapa_id');
    }
}