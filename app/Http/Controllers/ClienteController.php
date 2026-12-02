<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $cliente = Cliente::all();
        return view('sira2cliente', compact('cliente'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nit_cliente'    => 'required|unique:cliente,nit_cliente',
            'razon_social'   => 'required',
            'ubicacion_ppal' => 'required',
        ]);

        Cliente::create($request->all());
        return redirect()->route('cliente.index')->with('success', 'Cliente agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());
        return redirect()->route('cliente.index')->with('success', 'Cliente actualizado con éxito');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('cliente.index')->with('success', 'Cliente eliminado con éxito');
    }
}
