<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regional extends Model
{
    protected $table = 'regional';
    protected $primaryKey = 'id_Regional';
    public $timestamps = false;
    protected $fillable = ['codigo_reg', 'nombre_reg', 'codigo_desde', 'codigo_hasta'];
}