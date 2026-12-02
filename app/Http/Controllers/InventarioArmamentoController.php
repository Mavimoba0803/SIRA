<?php

namespace App\Http\Controllers;

use App\Models\InventarioArmamento;
use Illuminate\Http\Request;

class InventarioArmamentoController extends Controller
{
    public function index()
    {
        $inventario_armamento = InventarioArmamento::all();
        return view('sira2inventario', compact('inventario_armamento'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_Arma'    => 'required',
            'id_Revista' => 'required',
        ]);

        InventarioArmamento::create([
            'fecha'      => now()->toDateString(),
            'id_Arma'    => $request->id_Arma,
            'id_Revista' => $request->id_Revista,
        ]);

        return redirect()->route('inventario_armamento.index')->with('success', 'Inventario de arma generado con éxito');
    }
}