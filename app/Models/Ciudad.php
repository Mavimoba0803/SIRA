<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'ciudad';
    protected $primaryKey = 'id_Ciudad';
    public $timestamps = false;
    protected $fillable = ['codigo_ciudad', 'nombre_ciudad', 'id_regional'];
}