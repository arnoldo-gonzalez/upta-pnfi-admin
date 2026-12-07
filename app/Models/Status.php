<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre'])]
class Status extends Model
{
    protected $table = 'estados';

    public function users()
    {
        return $this->hasMany(User::class, 'estado_id');
    }
}