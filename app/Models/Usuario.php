<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = true;
    protected $fillable = [
        'nombre_usuario','correo_electronico','contrasena',
        'tipo_usuario','activo','fecha_registro'
    ];

    // Relaciones
    public function ongs()     { return $this->hasMany(Ong::class, 'id_usuario', 'id_usuario'); }
    public function empresas() { return $this->hasMany(Empresa::class, 'id_usuario', 'id_usuario'); }
}
