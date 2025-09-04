<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';

    // PK real = id_usuario (no autoincrementa)
    protected $primaryKey = 'id_usuario';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_usuario',
        'nombre', 'correo_electronico', 'telefono', 'sitio_web',
        'direccion', 'descripcion', 'logo_path', 'pais_telefono',
        'activo',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
