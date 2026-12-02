<?php

namespace App\Http\Controllers;

use App\Models\Novedad;
use App\Models\TipoNovedad;
use App\Models\Auditoria;
use Illuminate\Http\Request;

class NovedadController extends Controller
{
    public function index()
    {
        $novedad = Novedad::all();
        $tipo_novedad = TipoNovedad::all();
        return view('sira2novedad', compact('novedad', 'tipo_novedad'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'estado'         => 'required',
            'idUsuario'      => 'required',
            'id_Arma'        => 'required',
            'idTipo_novedad' => 'required',
        ]);

        $nuevaNovedad = Novedad::create($request->all());

        Auditoria::create([
            'codigo_auditoria'   => 'AUD-' . rand(100, 999),
            'fecha_modificacion' => now()->toDateString(),
            'campo_modificado'   => 'Creó novedad',
            'idUsuario'          => $request->idUsuario,
            'id_novedad'         => $nuevaNovedad->id_novedad,
        ]);

        return redirect()->route('novedad.index')->with('success', 'Novedad registrada y auditada con éxito');
    }

    public function update(Request $request, $id)
    {
        $novedad = Novedad::findOrFail($id);
        $novedad->update($request->all());

        Auditoria::create([
            'codigo_auditoria'   => 'AUD-' . rand(100, 999),
            'fecha_modificacion' => now()->toDateString(),
            'campo_modificado'   => 'Editó novedad',
            'idUsuario'          => $novedad->idUsuario,
            'id_novedad'         => $novedad->id_novedad,
        ]);

        return redirect()->route('novedad.index')->with('success', 'Novedad actualizada y auditada con éxito');
    }

    public function destroy($id)
    {
        $novedad = Novedad::findOrFail($id);
        $novedad->delete();
        return redirect()->route('novedad.index')->with('success', 'Novedad eliminada con éxito');
    }
}