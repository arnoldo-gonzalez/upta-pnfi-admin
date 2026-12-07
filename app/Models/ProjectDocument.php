<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['proyecto_id', 'tipo_documento_id', 'usuario_id', 'ruta_archivo', 'numero_envio', 'plantilla_protocolo_id'])]
class ProjectDocument extends Model
{
    protected $table = 'documentos_proyecto';

    use HasFactory;

    public function project(): BelongsTo { 
        return $this->belongsTo(Project::class, 'proyecto_id'); 
    }
    
    public function type(): BelongsTo { 
        return $this->belongsTo(DocumentType::class, 'tipo_documento_id'); 
    }
    
    public function uploader(): BelongsTo { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }

    public function protocolTemplate(): BelongsTo {
        return $this->belongsTo(ProtocolTemplate::class, 'plantilla_protocolo_id');
    }

    public function answers(): HasMany {
        return $this->hasMany(ProjectProtocolAnswer::class, 'documento_proyecto_id');
    }

    public function fieldCorrections(): HasMany {
        return $this->hasMany(ProjectProtocolFieldCorrection::class, 'documento_proyecto_id');
    }
    
}
