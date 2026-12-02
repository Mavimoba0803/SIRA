<?php

namespace App\Http\Controllers;

use App\Models\Revista;
use Illuminate\Http\Request;

class RevistaController extends Controller
{
    public function index()
    {
        $revista = Revista::all();
        return view('sira2revista', compact('revista'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aseo_arma'   => 'required',
            'observaciones' => 'required',
            'impronta_img' => 'required',
            'municion' => 'required',
            'id_arma' => 'required',
            'idusuario' => 'required',

        ]);

        Revista::create([
            'fechahora_revista' => now(),
            'aseo_arma'         => $request->aseo_arma,
            'observaciones'     => $request->observaciones,
            'impronta_img'      => $request->impronta_img,
            'municion'          => $request->municion,
            'id_arma'           => $request->id_arma,
            'idusuario'         => $request->idusuario,
        ]);

        
        return redirect()->route('revista.index')->with('success', 'Revista agregada con éxito');
    }

    public function update(Request $request, $id)
    {
        $revista = Revista::findOrFail($id);
        $revista->update($request->all());
        return redirect()->route('revista.index')->with('success', 'Revista actualizada con éxito');
    }

    public function destroy($id)
    {
        $revista = Revista::findOrFail($id);
        $revista->delete();
        return redirect()->route('revista.index')->with('success', 'Revista eliminada con éxito');
    }
}