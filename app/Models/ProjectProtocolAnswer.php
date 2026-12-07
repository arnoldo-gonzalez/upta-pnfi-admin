<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['documento_proyecto_id', 'clave_marcador', 'valor'])]
class ProjectProtocolAnswer extends Model
{
    protected $table = 'respuestas_protocolo';

    public function projectDocument(): BelongsTo { 
        return $this->belongsTo(ProjectDocument::class, 'documento_proyecto_id'); 
    }
}
