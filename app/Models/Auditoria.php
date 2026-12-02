<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditoria';
    protected $primaryKey = 'id_Auditoria';
    public $timestamps = false;
    protected $fillable = ['codigo_auditoria', 'fecha_modificacion', 'campo_modificado', 'idUsuario', 'id_novedad'];
}