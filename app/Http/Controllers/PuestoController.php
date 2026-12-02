<?php

namespace App\Http\Controllers;

use App\Models\Puesto;
use Illuminate\Http\Request;

class PuestoController extends Controller
{
    public function index()
    {
        $puesto = Puesto::all();
        return view('sira2puesto', compact('puesto'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_puesto'    => 'required',
            'ubicacion_puesto'   => 'required',
            'id_cliente' => 'required',
        ]);

        Puesto::create($request->all());
        return redirect()->route('puesto.index')->with('success', 'Puesto agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $puesto = Puesto::findOrFail($id);
        $puesto->update($request->all());
        return redirect()->route('puesto.index')->with('success', 'Puesto actualizado con éxito');
    }

    public function destroy($id)
    {
        $puesto = Puesto::findOrFail($id);
        $puesto->delete();
        return redirect()->route('puesto.index')->with('success', 'Puesto eliminado con éxito');
    }
}
