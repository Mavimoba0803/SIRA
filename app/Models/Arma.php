<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arma extends Model

{
    protected $table = 'arma';
    protected $primaryKey = 'idArma';
    public $timestamps = false;
    protected $fillable = ['serial', 'calibre', 'id_puesto', 'id_Tipoarma'];
}
