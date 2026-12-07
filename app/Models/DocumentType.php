<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class DocumentType extends Model
{
    protected $table = 'tipos_documento';

    use HasFactory;

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class, 'tipo_documento_id');
    }
}