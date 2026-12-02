<?php

namespace App\Http\Controllers;

use App\Models\Regional;
use Illuminate\Http\Request;

class RegionalController extends Controller
{
    public function index()
    {
        $regional = Regional::all();
        return view('sira2regional', compact('regional'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo_reg'    => 'required',
            'nombre_reg'   => 'required',
            'id_ciudad' => 'required',
        ]);

        Regional::create($request->all());
        return redirect()->route('regional.index')->with('success', 'Regional agregada con éxito');
    }

    public function update(Request $request, $id)
    {
        $regional = Regional::findOrFail($id);
        $regional->update($request->all());
        return redirect()->route('regional.index')->with('success', 'Regional actualizada con éxito');
    }

    public function destroy($id)
    {
        $regional = Regional::findOrFail($id);
        $regional->delete();
        return redirect()->route('regional.index')->with('success', 'Regional eliminada con éxito');
    }
}
