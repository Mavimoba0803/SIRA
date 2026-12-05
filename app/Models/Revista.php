<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revista extends Model
{
    protected $table = 'revista';
    protected $primaryKey = 'idRevista';
    public $timestamps = false;
    protected $fillable = ['fechahora_revista', 'aseo_arma', 'observaciones', 'impronta_img', 'municion', 'id_arma', 'idusuario', 'id_puesto'];
}
