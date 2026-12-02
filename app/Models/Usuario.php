<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'idUsuario';
    public $timestamps = false;
    protected $fillable = ['cedula', 'apellido', 'nombres', 'email', 'celular', 'id_rol','clave'];
}