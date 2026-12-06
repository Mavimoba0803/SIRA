@extends('layouts.menu')

@section('title', 'SIRA - Consultar Revista')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Consultar Revista</h1>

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
        <form method="get" action="{{ route('revista.consulta') }}" class="user-form">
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

        <p class="mt-4">Revistas encontradas: <strong>{{ $revistas->count() }}</strong></p>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Ciudad</th>
                    <th>Puesto</th>
                    <th>Serial</th>
                    <th>Aseo</th>
                    <th>Munición</th>
                    <th>Observaciones</th>
                    <th>Supervisor</th>
                    <th>Impronta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($revistas as $r)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($r->fechahora_revista)->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->ciudad ?? '-' }}</td>
                        <td>{{ $r->puesto ?? '-' }}</td>
                        <td>{{ $r->serial }}</td>
                        <td>{{ $r->aseo_arma }}</td>
                        <td>{{ $r->municion }}</td>
                        <td>{{ $r->observaciones ?? '-' }}</td>
                        <td>{{ trim($r->nombres . ' ' . $r->apellido) }}</td>
                        <td>
                            @if($r->impronta_img)
                                <a href="{{ asset('storage/' . $r->impronta_img) }}" target="_blank">Ver</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No hay revistas para esta consulta</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
