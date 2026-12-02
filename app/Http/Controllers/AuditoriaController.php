<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;


class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Auditoria::query();

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_modificacion', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->filled('idUsuario')) {
            $query->where('idUsuario', $request->idUsuario);
        }

        $auditoria = $query->get();
        return view('sira2gestionauditoria', compact('auditoria'));
    }
}