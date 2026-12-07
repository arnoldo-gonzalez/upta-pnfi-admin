<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre'])]
class CriteriaType extends Model
{
    protected $table = 'tipos_criterio';

    use HasFactory;

    public function criteria()
    {
        return $this->hasMany(EvaluationCriteria::class, 'tipo_criterio_id');
    }
}