<?php

namespace App\Http\Controllers;

use App\Models\InventarioGeneral;
use Illuminate\Http\Request;

class InventarioGeneralController extends Controller
{
    public function index()
    {
        $inventario_general = InventarioGeneral::all();
        return view('sira2gestionesinventario', compact('inventario_general'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idinventario_armamento' => 'required',
        ]);

        InventarioGeneral::create([
            'fecha'                   => now()->toDateString(),
            'idinventario_armamento' => $request->idinventario_armamento,
        ]);

        return redirect()->route('inventario_general.index')->with('success', 'Inventario general generado con éxito');
    }

    
}