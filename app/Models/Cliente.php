<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'idCliente';
    public $timestamps = false;
    protected $fillable = ['nit_cliente', 'razon_social', 'ubicacion_ppal'];
}