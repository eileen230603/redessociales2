<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    // PK real = evento_id (autoincrementa)
    protected $primaryKey = 'evento_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'titulo', 'descripcion', 'f_inicio', 'f_final', 'locacion',
        'ong_id', 'tipo_evento', 'banner_path',
    ];

    // Ojo: tu FK ong_id apunta a ongs.id_usuario
    public function ong()
    {
        return $this->belongsTo(Ong::class, 'ong_id', 'id_usuario');
    }

    public function invitados()
    {
        return $this->hasMany(Invitado::class, 'evento_id', 'evento_id');
    }
}
