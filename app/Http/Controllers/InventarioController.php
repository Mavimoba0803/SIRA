<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Regional;
use App\Support\Sira;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $regionalId = $request->query('regional');
        $ciudadId = $request->query('ciudad');
        $mes = Sira::mes($request->query('mes'));

        return view('inventario', [
            'regionales' => Regional::orderBy('nombre_reg')->get(),
            'regionalId' => $regionalId,
            'ciudades' => Ciudad::when($regionalId, fn ($q) => $q->where('id_regional', $regionalId))
                                ->orderBy('nombre_ciudad')->get(),
            'ciudadId' => $ciudadId,
            'mes'      => $mes,
            'armas'    => Sira::armas($ciudadId, $mes, $regionalId),
        ]);
    }
}
