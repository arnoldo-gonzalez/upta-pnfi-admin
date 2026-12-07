<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'ruta_docx', 'esquema_json', 'activo', 'creado_por'])]
class ProtocolTemplate extends Model
{
    protected $table = 'plantillas_protocolo';

    protected $casts = [
        'esquema_json' => 'array',
    ];

    public function getSchemaAttribute()
    {
        return $this->esquema_json;
    }

    public static function active()
    {
        return self::where('activo', true)->latest('id')->first();
    }
}