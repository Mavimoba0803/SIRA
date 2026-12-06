<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Regional;
use App\Support\Sira;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CatalogoController extends Controller
{
    private function cfg($modulo): array
    {
        $c = config('catalogos.' . $modulo);
        abort_if(!$c, 404);
        return $c;
    }

    private function opciones(array $c): array
    {
        $ops = [];
        foreach ($c['campos'] as $campo) {
            if (isset($campo['select'])) {
                $s = $campo['select'];
                $ops[$campo['name']] = $s['modelo']::orderBy($s['texto'])->pluck($s['texto'], $s['valor'])->all();
            }
        }
        return $ops;
    }

    private function reglas(array $c, $id = null): array
    {
        $reglas = [];
        foreach ($c['campos'] as $campo) {
            if (!empty($campo['auto'])) {
                continue; // se asigna solo, no se valida lo que llegue del formulario
            }
            $r = ['required'];
            if (!empty($campo['numerico'])) {
                $r[] = 'integer';
                $r[] = 'min:1';
                $r[] = 'max:999999';
            } elseif (isset($campo['max'])) {
                $r[] = 'max:' . $campo['max'];
            }
            if (isset($campo['select'])) {
                $r[] = 'exists:' . (new $campo['select']['modelo'])->getTable() . ',' . $campo['select']['valor'];
            }
            if ($campo['name'] === $c['buscar'] && empty ($c['repetible'])) {
                $r[] = Rule::unique($c['tabla'], $campo['name'])->ignore($id, $c['pk']);
            }
            $reglas[$campo['name']] = $r;
        }
        return $reglas;
    }

    /** Siguiente código libre dentro del rango de la regional (ej. 1000, 1001, ...). */
    private function siguienteCodigo($regionalId): string
    {
        $reg = Regional::findOrFail($regionalId);

        if (!$reg->codigo_desde || !$reg->codigo_hasta) {
            throw ValidationException::withMessages([
                'id_regional' => 'Esta regional no tiene rango de códigos. Defínelo en Gestión de Regionales.',
            ]);
        }

        $ultimo = Ciudad::where('id_regional', $reg->id_Regional)
            ->whereRaw('CAST(codigo_ciudad AS UNSIGNED) BETWEEN ? AND ?', [$reg->codigo_desde, $reg->codigo_hasta])
            ->selectRaw('MAX(CAST(codigo_ciudad AS UNSIGNED)) as ultimo')
            ->value('ultimo');

        $siguiente = $ultimo ? $ultimo + 1 : $reg->codigo_desde;

        if ($siguiente > $reg->codigo_hasta) {
            throw ValidationException::withMessages([
                'id_regional' => 'Se agotó el rango de códigos de esta regional (' . $reg->codigo_desde . ' a ' . $reg->codigo_hasta . ').',
            ]);
        }

        return (string) $siguiente;
    }

    /** El rango de una regional debe ser válido y no cruzarse con el de otra. */
    private function validarRango(array $datos, $id = null): void
    {
        $desde = (int) $datos['codigo_desde'];
        $hasta = (int) $datos['codigo_hasta'];

        if ($hasta < $desde) {
            throw ValidationException::withMessages([
                'codigo_hasta' => 'El código final debe ser mayor o igual al inicial.',
            ]);
        }

        $cruza = Regional::where('id_Regional', '!=', $id ?? 0)
            ->whereNotNull('codigo_desde')
            ->where('codigo_desde', '<=', $hasta)
            ->where('codigo_hasta', '>=', $desde)
            ->exists();

        if ($cruza) {
            throw ValidationException::withMessages([
                'codigo_desde' => 'Ese rango se cruza con el de otra regional.',
            ]);
        }
    }

    private function nombres(array $c): array
    {
        return collect($c['campos'])->pluck('label', 'name')->all();
    }

    private function vista($modulo, $registro = null, $error = null)
    {
        $c = $this->cfg($modulo);
        return view('catalogo', [
            'modulo'   => $modulo,
            'c'        => $c,
            'registro' => $registro,
            'error'    => $error,
            'filas'    => $c['modelo']::orderBy($c['pk'])->get(),
            'opciones' => $this->opciones($c),
        ]);
    }

    public function index(Request $request, $modulo)
    {
        $c = $this->cfg($modulo);
        $q = trim($request->query('q', ''));

        if ($q === '') {
            return $this->vista($modulo);
        }

        $registro = $c['modelo']::where($c['buscar'], $q)->first();

        if (!$registro) {
            return $this->vista($modulo, null, 'No encontrado. Puedes registrarlo con Guardar.');
        }

        return $this->vista($modulo, $registro);
    }

    public function store(Request $request, $modulo)
    {
        $c = $this->cfg($modulo);
        $datos = $request->validate($this->reglas($c), [], $this->nombres($c));

        if ($modulo === 'regional') {
            $this->validarRango($datos);
        }
        if ($modulo === 'ciudad') {
            $datos['codigo_ciudad'] = $this->siguienteCodigo($datos['id_regional']);
        }

        $c['modelo']::create($datos);
        Sira::auditar('Creó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo, 'q' => $datos[$c['buscar']]])
            ->with('success', 'Registro agregado con éxito');
    }

    public function update(Request $request, $modulo, $id)
    {
        $c = $this->cfg($modulo);
        $registro = $c['modelo']::findOrFail($id);
        $datos = $request->validate($this->reglas($c, $id), [], $this->nombres($c));

        if ($modulo === 'regional') {
            $this->validarRango($datos, $id);
        }
        // Si la ciudad cambia de regional, recibe un código nuevo de esa regional
        if ($modulo === 'ciudad' && (string) $registro->id_regional !== (string) $datos['id_regional']) {
            $datos['codigo_ciudad'] = $this->siguienteCodigo($datos['id_regional']);
        }

        $registro->update($datos);
        Sira::auditar('Editó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo, 'q' => $datos[$c['buscar']]])
            ->with('success', 'Registro actualizado con éxito');
    }

    public function destroy($modulo, $id)
    {
        $c = $this->cfg($modulo);

        try {
            $c['modelo']::findOrFail($id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('catalogo.index', ['modulo' => $modulo])
                ->withErrors(['No se puede eliminar: tiene registros asociados.']);
        }

        Sira::auditar('Eliminó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo])
            ->with('success', 'Registro eliminado con éxito');
    }
}
