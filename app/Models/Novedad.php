<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Novedad extends Model
{
    protected $table = 'novedad';
    protected $primaryKey = 'id_novedad';
    public $timestamps = false;
    protected $fillable = ['estado', 'idUsuario', 'id_Arma', 'idTipo_novedad', 'descripcion', 'fecha'];
}
