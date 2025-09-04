<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitado extends Model
{
    protected $table = 'invitados';

    // PK real = invitado_id (autoincrementa)
    protected $primaryKey = 'invitado_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'evento_id', 'nombre', 'email', 'carnet', 'numero',
        'asistencia', 'tipo_invitado', 'activo',
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id', 'evento_id');
    }
}
