<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoNovedad extends Model
{
    protected $table = 'tipo_novedad';
    protected $primaryKey = 'idTipo _novedad'; // Incluye el espacio tal como está en tu SQL
    public $timestamps = false;
    protected $fillable = ['nombre_Tiponovedad'];
}