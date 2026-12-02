<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioGeneral extends Model
{
    protected $table = 'inventario_general';
    protected $primaryKey = 'idInventario_general';
    public $timestamps = false;
    protected $fillable = ['fecha', 'id_inventario_armamento'];
}