<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre'])]
class EventType extends Model
{
    protected $table = 'tipos_evento';

    use HasFactory;

    public function events()
    {
        return $this->hasMany(Event::class, 'tipo_evento_id');
    }
}