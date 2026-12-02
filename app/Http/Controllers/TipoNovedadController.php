<?php

namespace App\Http\Controllers;

use App\Models\TipoNovedad;
use Illuminate\Http\Request;

class TipoNovedadController extends Controller
{
    public function index()
    {
        return redirect()->route('novedad.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_Tiponovedad' => 'required',
        ]);

        TipoNovedad::create($request->all());
        return redirect()->route('novedad.index')->with('success', 'Tipo de novedad agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $tipo_novedad = TipoNovedad::findOrFail($id);
        $tipo_novedad->update($request->all());
        return redirect()->route('novedad.index')->with('success', 'Tipo de novedad actualizado con éxito');
    }

    public function destroy($id)
    {
        $tipo_novedad = TipoNovedad::findOrFail($id);
        $tipo_novedad->delete();
        return redirect()->route('novedad.index')->with('success', 'Tipo de novedad eliminado con éxito');
    }
}