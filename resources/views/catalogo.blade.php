@extends('layouts.menu')

@section('title', 'SIRA - ' . $c['titulo'])

@section('content')

@php $idRegistro = $registro->{$c['pk']} ?? null; @endphp

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">{{ $c['titulo'] }}</h1>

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

        <form class="user-form" id="formCatalogo" action="{{ route('catalogo.store', ['modulo' => $modulo]) }}" method="post">
            @csrf
            <input type="hidden" name="_method" id="metodo" value="POST">

            @foreach($c['campos'] as $i => $campo)
                @php $valor = old($campo['name'], $registro->{$campo['name']} ?? ''); @endphp

                <div class="field">
                    <label for="{{ $campo['name'] }}">{{ $campo['label'] }}:</label>

                    @if(isset($campo['select']))
                        <select id="{{ $campo['name'] }}" name="{{ $campo['name'] }}" required>
                            <option value="" disabled {{ $valor === '' || $valor === null ? 'selected' : '' }}>Seleccione una opción</option>
                            @foreach($opciones[$campo['name']] as $idOp => $textoOp)
                                <option value="{{ $idOp }}" {{ (string) $valor === (string) $idOp ? 'selected' : '' }}>{{ $textoOp }}</option>
                            @endforeach
                        </select>

                    @elseif(!empty($campo['auto']))
                        <input type="text" id="{{ $campo['name'] }}" name="{{ $campo['name'] }}" value="{{ $valor }}"
                               readonly placeholder="Se asigna automáticamente al guardar" style="background-color: #edf2f7;">

                    @elseif($i === 0)
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="text" id="{{ $campo['name'] }}" name="{{ $campo['name'] }}" maxlength="{{ $campo['max'] ?? 100 }}"
                                   autocomplete="off" placeholder="Escribe para buscar o crear" value="{{ $valor }}" required>
                            <button type="button" id="btnBuscar" class="btn-guardar" style="padding: 6px 14px; font-size: 0.9rem;">Buscar</button>
                        </div>

                    @else
                        <input type="text" id="{{ $campo['name'] }}" name="{{ $campo['name'] }}" maxlength="{{ $campo['max'] ?? 100 }}"
                               autocomplete="off" value="{{ $valor }}" required>
                    @endif
                </div>
            @endforeach

            <div class="form-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" id="btnGuardar" class="btn-guardar" {{ !empty($registro) ? 'disabled' : '' }}>Guardar</button>
                <button type="button" id="btnActualizar" class="btn-guardar" style="background-color: #2c5282;" {{ empty($registro) ? 'disabled' : '' }}>Actualizar</button>
                <button type="button" id="btnEliminar" class="btn-guardar" style="background-color: #9b2c2c;" {{ empty($registro) ? 'disabled' : '' }}>Eliminar</button>
                <button type="button" id="btnLimpiar" class="btn-guardar" style="background-color: #718096;">Limpiar</button>
            </div>
        </form>

        <h2 class="mt-4">Registros</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    @foreach($c['campos'] as $campo)
                        <th>{{ $campo['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($filas as $f)
                    <tr>
                        @foreach($c['campos'] as $i => $campo)
                            @php $v = $f->{$campo['name']}; @endphp
                            <td>
                                @if(isset($campo['select']))
                                    {{ $opciones[$campo['name']][$v] ?? '-' }}
                                @elseif($i === 0)
                                    <a href="{{ route('catalogo.index', ['modulo' => $modulo, 'q' => $v]) }}">{{ $v }}</a>
                                @else
                                    {{ $v }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($c['campos']) }}" class="text-center">Aún no hay registros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<script>
    const form = document.getElementById('formCatalogo');
    const metodo = document.getElementById('metodo');

    document.getElementById('btnBuscar').addEventListener('click', function () {
        const valor = document.getElementById('{{ $c['campos'][0]['name'] }}').value;
        window.location = "{{ route('catalogo.index', ['modulo' => $modulo]) }}?q=" + encodeURIComponent(valor);
    });

    document.getElementById('btnLimpiar').addEventListener('click', function () {
        window.location = "{{ route('catalogo.index', ['modulo' => $modulo]) }}";
    });

    @if(!empty($registro))
    document.getElementById('btnActualizar').addEventListener('click', function () {
        if (!form.reportValidity()) return;
        form.action = "{{ route('catalogo.update', ['modulo' => $modulo, 'id' => $idRegistro]) }}";
        metodo.value = 'PUT';
        form.submit();
    });

    document.getElementById('btnEliminar').addEventListener('click', function () {
        if (!confirm('¿Seguro que quieres eliminar este registro?')) return;
        form.action = "{{ route('catalogo.destroy', ['modulo' => $modulo, 'id' => $idRegistro]) }}";
        metodo.value = 'DELETE';
        form.submit();
    });
    @endif
</script>

@endsection
