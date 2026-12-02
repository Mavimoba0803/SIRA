<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioArmamento extends Model
{
    protected $table = 'inventario_armamento';
    protected $primaryKey = 'idInventario_armamento';
    public $timestamps = false;
    protected $fillable = ['fecha', 'id_Arma', 'id_Revista'];
}
