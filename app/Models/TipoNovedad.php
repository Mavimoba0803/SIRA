<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoNovedad extends Model
{
    protected $table = 'tipo_novedad';
    protected $primaryKey = 'idTipo_novedad';
    public $timestamps = false;
    protected $fillable = ['nombre_Tiponovedad'];
}