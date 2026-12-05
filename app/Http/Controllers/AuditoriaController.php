<?php

namespace App\Http\Controllers;

use App\Support\Sira;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->query('fecha');
        $texto = trim($request->query('texto', ''));

        return view('auditoria', [
            'fecha'       => $fecha,
            'texto'       => $texto,
            'auditorias'  => Sira::auditorias($fecha ?: null, $texto ?: null),
        ]);
    }
}
