<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class TutorRequestStatus extends Model
{
    protected $table = 'estados_solicitud_tutor';

    use HasFactory;

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'estado_solicitud_tutor_id');
    }
}
