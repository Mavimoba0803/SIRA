<?php

namespace App\Http\Controllers;

use App\Models\TipoArma;
use Illuminate\Http\Request;

class TipoArmaController extends Controller
{
    public function index()
    {
        return redirect()->route('arma.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_Tipoarma' => 'required|unique:tipo_arma,nombre_Tipoarma',
        ]);

        TipoArma::create($request->all());
        return redirect()->route('arma.index')->with('success', 'Tipo de arma agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $tipo_arma = TipoArma::findOrFail($id);
        $tipo_arma->update($request->all());
        return redirect()->route('arma.index')->with('success', 'Tipo de arma actualizado con éxito');
    }

    public function destroy($id)
    {
        $tipo_arma = TipoArma::findOrFail($id);
        $tipo_arma->delete();
        return redirect()->route('arma.index')->with('success', 'Tipo de arma eliminado con éxito');
    }
}