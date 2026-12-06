<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    protected $table = 'puesto';
    protected $primaryKey = 'idPuesto';
    public $timestamps = false;
    protected $fillable = ['nombre_puesto', 'ubicacion_puesto', 'id_cliente', 'id_ciudad'];
}