<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['usuario_id', 'accion', 'descripcion', 'direccion_ip'])]
class AuditLog extends Model
{
    protected $table = 'registros_auditoria';

    use HasFactory;

    protected static function booted(): void
    {
        // La auditoría es append-only: no se edita ni se elimina desde la app.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Método Helper para registrar eventos fácilmente
    public static function record($action, $descripcion)
    {
        return self::create([
            'usuario_id' => auth()->id(),
            'accion' => $action,
            'descripcion' => $descripcion,
            'direccion_ip' => request()->ip(),
        ]);
    }
}