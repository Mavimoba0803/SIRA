<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index()
    {
        $rol = Rol::all();
        return view('sira2rol', compact('rol'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_rol'    => 'required',

        ]);

        Rol::create($request->all());
        return redirect()->route('rol.index')->with('success', 'Rol agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $rol = Rol::findOrFail($id);
        $rol->update($request->all());
        return redirect()->route('rol.index')->with('success', 'Rol actualizado con éxito');
    }

    public function destroy($id)
    {
        $rol = Rol::findOrFail($id);
        $rol->delete();
        return redirect()->route('rol.index')->with('success', 'Rol eliminado con éxito');
    }
}