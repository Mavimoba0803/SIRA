@extends('layouts.menu')

@section('title', 'SIRA - Registrar Revista')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Registrar Revista</h1>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <ul style="color: red; text-align: left;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif
        <form method="get" action="{{ route('revista.index') }}" class="user-form">
            <div class="form-row">
                <div class="field">
                    <label for="regional">Regional:</label>
                    <select id="regional" name="regional" onchange="document.getElementById('ciudad').value=''; this.form.submit();">
                        <option value="">Todas</option>
                        @foreach($regionales as $re)
                            <option value="{{ $re->id_Regional }}" {{ (string) $regionalId === (string) $re->id_Regional ? 'selected' : '' }}>
                                {{ $re->nombre_reg }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="ciudad">Ciudad:</label>
                    <select id="ciudad" name="ciudad">
                        <option value="">Todas</option>
                        @foreach($ciudades as $ci)
                            <option value="{{ $ci->id_Ciudad }}" {{ (string) $ciudadId === (string) $ci->id_Ciudad ? 'selected' : '' }}>
                                {{ $ci->nombre_ciudad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="mes">Mes:</label>
                    <input type="month" id="mes" name="mes" value="{{ $mes }}" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-guardar">Consultar</button>
            </div>
        </form>

        @php
            $total = $armas->count();
            $hechas = $armas->whereNotNull('idRevista')->count();
        @endphp

        <p class="mt-4">
            Armas: <strong>{{ $total }}</strong> &nbsp;|&nbsp;
            Revisadas: <strong style="color: green;">{{ $hechas }}</strong> &nbsp;|&nbsp;
            Pendientes: <strong style="color: #b7791f;">{{ $total - $hechas }}</strong>
        </p>

        @unless($esMesActual)
            <p style="color: #b7791f;">Solo se pueden registrar revistas del mes actual.</p>
        @endunless

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Ciudad</th>
                    <th>Cliente</th>
                    <th>Puesto</th>
                    <th>Serial</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($armas as $a)
                    <tr>
                        <td>{{ $a->ciudad }}</td>
                        <td>{{ $a->cliente }}</td>
                        <td>{{ $a->puesto }}</td>
                        <td>{{ $a->serial }}</td>
                        <td>{{ $a->tipo ?? '-' }}</td>
                        <td>
                            @if($a->idRevista)
                                <span style="color: green;">Revisada</span>
                            @else
                                <span style="color: #b7791f;">Pendiente</span>
                            @endif
                        </td>
                        <td>
                            @if($a->idRevista)
                                {{ \Carbon\Carbon::parse($a->fechahora_revista)->format('d/m/Y') }}
                            @elseif($esMesActual)
                                <a href="{{ route('revista.crear', $a->idArma) }}" class="btn-guardar"
                                   style="padding: 4px 14px; font-size: 14px; text-decoration: none;">Registrar</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay armas para esta consulta</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
