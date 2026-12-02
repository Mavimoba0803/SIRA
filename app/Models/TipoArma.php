<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoArma extends Model
{
    protected $table = 'tipo_arma';
    protected $primaryKey = 'idTipo_arma';
    public $timestamps = false;
    protected $fillable = ['nombre_Tipoarma'];
}
