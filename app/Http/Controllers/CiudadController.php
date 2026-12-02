<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use Illuminate\Http\Request;

class CiudadController extends Controller
{
    public function index()
    {
        $ciudad = Ciudad::all();
        return view('sira2ciudad', compact('ciudad'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo_ciudad'    => 'required',
            'nombre_ciudad'   => 'required',
            'id_cliente' => 'required',
        ]);

        Ciudad::create($request->all());
        return redirect()->route('ciudad.index')->with('success', 'Ciudad agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $ciudad = Ciudad::findOrFail($id);
        $ciudad->update($request->all());
        return redirect()->route('ciudad.index')->with('success', 'Ciudad actualizada con éxito');
    }

    public function destroy($id)
    {
        $ciudad = Ciudad::findOrFail($id);
        $ciudad->delete();
        return redirect()->route('ciudad.index')->with('success', 'Ciudad eliminado con éxito');
    }
}
