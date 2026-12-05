<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Support\Sira;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $ciudadId = $request->query('ciudad');
        $mes = Sira::mes($request->query('mes'));

        return view('inventario', [
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
            'ciudadId' => $ciudadId,
            'mes'      => $mes,
            'armas'    => Sira::armas($ciudadId, $mes),
        ]);
    }
}
