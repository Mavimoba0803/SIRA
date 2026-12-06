@extends('layouts.menu')

@section('title', 'SIRA - Gestión de Armamento')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Gestión de Armamento</h1>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        @if(!empty($error))
            <p style="color: #b7791f;">{{ $error }}</p>
        @endif
        @if($errors->any())
            <ul style="color: red; text-align: left;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif

        <form class="user-form" id="formArmamento" action="{{ route('arma.store') }}" method="post">
            @csrf
            <input type="hidden" name="_method" id="metodo" value="POST">

            <div class="field">
                <label for="serial">Serial:</label>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="text" id="serial" name="serial" maxlength="8" placeholder="Escribe el serial" autocomplete="off"
                           value="{{ old('serial', $arma->serial ?? '') }}" required>
                    <button type="button" id="btnBuscar" class="btn-guardar" style="padding: 6px 14px; font-size: 0.9rem;">Buscar</button>
                </div>
            </div>

            @php
                $puestoSel  = old('id_puesto', $arma->id_puesto ?? null);
                $puestoObj  = $puestos->firstWhere('idPuesto', $puestoSel);
                $clienteSel = optional($puestoObj)->id_cliente;
                $ciudadSel  = optional($puestoObj)->id_ciudad;
                $tipoSel    = old('id_Tipoarma', $arma->id_Tipoarma ?? null);
            @endphp

            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="id_cliente">Cliente:</label>
                    <select id="id_cliente" name="id_cliente">
                        <option value="" disabled {{ $clienteSel ? '' : 'selected' }}>Seleccione un cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->idCliente }}" {{ $clienteSel == $cliente->idCliente ? 'selected' : '' }}>
                                {{ $cliente->razon_social }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="id_ciudad">Ciudad:</label>
                    <select id="id_ciudad" name="id_ciudad"></select>
                </div>
            </div>

            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="id_puesto">Puesto:</label>
                    <select id="id_puesto" name="id_puesto" required></select>
                </div>

                <div class="field">
                    <label for="tipo_arma">Tipo de arma:</label>
                    <select id="tipo_arma" name="id_Tipoarma" required>
                        <option value="" disabled {{ $tipoSel ? '' : 'selected' }}>Seleccione un tipo</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->idTipo_arma }}" {{ $tipoSel == $tipo->idTipo_arma ? 'selected' : '' }}>
                                {{ $tipo->nombre_Tipoarma }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="calibre">Calibre:</label>
                    <input type="text" id="calibre" name="calibre" maxlength="5" placeholder="Ej: 9mm"
                           value="{{ old('calibre', $arma->calibre ?? '') }}" required>
                </div>
            </div>

            <div class="form-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" id="btnGuardar" class="btn-guardar" {{ !empty($arma) ? 'disabled' : '' }}>Guardar</button>
                <button type="button" id="btnActualizar" class="btn-guardar" style="background-color: #2c5282;" {{ empty($arma) ? 'disabled' : '' }}>Actualizar</button>
                <button type="button" id="btnEliminar" class="btn-guardar" style="background-color: #9b2c2c;" {{ empty($arma) ? 'disabled' : '' }}>Eliminar</button>
                <button type="button" id="btnLimpiar" class="btn-guardar" style="background-color: #718096;">Limpiar</button>
            </div>
        </form>

        <h2 class="mt-4">Resultado de la búsqueda</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Serial</th>
                    <th>Cliente</th>
                    <th>Ciudad</th>
                    <th>Puesto</th>
                    <th>Tipo de arma</th>
                    <th>Calibre</th>
                </tr>
            </thead>
            <tbody>
                @forelse($armas as $a)
                    @php $p = $puestos->firstWhere('idPuesto', $a->id_puesto); @endphp
                    <tr>
                        <td>{{ $a->serial }}</td>
                        <td>{{ $clientes->firstWhere('idCliente', optional($p)->id_cliente)->razon_social ?? '-' }}</td>
                        <td>{{ $ciudades->firstWhere('id_Ciudad', optional($p)->id_ciudad)->nombre_ciudad ?? '-' }}</td>
                        <td>{{ optional($p)->nombre_puesto ?? '-' }}</td>
                        <td>{{ $tipos->firstWhere('idTipo_arma', $a->id_Tipoarma)->nombre_Tipoarma ?? '-' }}</td>
                        <td>{{ $a->calibre }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Aún no hay resultados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<script>
    const form = document.getElementById('formArmamento');
    const metodo = document.getElementById('metodo');

    // ---- Filtros en cadena: Cliente -> Ciudad -> Puesto ----
    @php
        $listaPuestos = $puestos->map(fn ($p) => [
            'id' => $p->idPuesto, 'nombre' => $p->nombre_puesto,
            'cliente' => $p->id_cliente, 'ciudad' => $p->id_ciudad,
        ])->values();
        $listaCiudades = $ciudades->map(fn ($c) => ['id' => $c->id_Ciudad, 'nombre' => $c->nombre_ciudad])->values();
    @endphp
    const puestos  = @json($listaPuestos);
    const ciudades = @json($listaCiudades);
    const inicial  = { ciudad: @json($ciudadSel), puesto: @json($puestoSel) };

    const selCliente = document.getElementById('id_cliente');
    const selCiudad  = document.getElementById('id_ciudad');
    const selPuesto  = document.getElementById('id_puesto');

    function opcion(valor, texto, marcada) {
        const o = document.createElement('option');
        o.value = valor;
        o.textContent = texto;
        if (marcada) o.selected = true;
        return o;
    }

    function reiniciar(select, texto) {
        select.innerHTML = '';
        const o = opcion('', texto, true);
        o.disabled = true;
        select.appendChild(o);
    }

    function llenarCiudades(ciudadSel) {
        const cliente = selCliente.value;
        reiniciar(selPuesto, 'Seleccione primero la ciudad');

        if (!cliente) {
            reiniciar(selCiudad, 'Seleccione primero un cliente');
            return;
        }

        const ids = [...new Set(puestos.filter(p => String(p.cliente) === cliente).map(p => String(p.ciudad)))];
        const lista = ciudades.filter(c => ids.includes(String(c.id)));

        reiniciar(selCiudad, lista.length ? 'Seleccione una ciudad' : 'Este cliente no tiene puestos');
        lista.forEach(c => selCiudad.appendChild(opcion(c.id, c.nombre, String(c.id) === String(ciudadSel))));
    }

    function llenarPuestos(puestoSel) {
        const lista = puestos.filter(p =>
            String(p.cliente) === selCliente.value && String(p.ciudad) === selCiudad.value);

        reiniciar(selPuesto, lista.length ? 'Seleccione un puesto' : 'Sin puestos en esta ciudad');
        lista.forEach(p => selPuesto.appendChild(opcion(p.id, p.nombre, String(p.id) === String(puestoSel))));
    }

    selCliente.addEventListener('change', () => llenarCiudades(null));
    selCiudad.addEventListener('change', () => llenarPuestos(null));

    llenarCiudades(inicial.ciudad);
    if (selCiudad.value) llenarPuestos(inicial.puesto);

    // Buscar
    document.getElementById('btnBuscar').addEventListener('click', function () {
        const serial = document.getElementById('serial').value;
        window.location = "{{ route('arma.buscar') }}?serial=" + encodeURIComponent(serial);
    });

    // Limpiar: vacía campos, tabla y mensajes, y reactiva Guardar
    document.getElementById('btnLimpiar').addEventListener('click', function () {
        window.location = "{{ route('arma.index') }}";
    });

    @if(!empty($arma))
    // Actualizar
    document.getElementById('btnActualizar').addEventListener('click', function () {
        if (!form.reportValidity()) return;
        form.action = "{{ route('arma.update', $arma->idArma) }}";
        metodo.value = 'PUT';
        form.submit();
    });

    // Eliminar
    document.getElementById('btnEliminar').addEventListener('click', function () {
        if (!confirm('¿Seguro que quieres eliminar esta arma?')) return;
        form.action = "{{ route('arma.destroy', $arma->idArma) }}";
        metodo.value = 'DELETE';
        form.submit();
    });
    @endif
</script>

@endsection