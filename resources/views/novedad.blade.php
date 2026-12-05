@extends('layouts.menu')

@section('title', 'SIRA - Consultar Novedades')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Consultar Novedades</h1>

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

        <form method="get" action="{{ route('novedad.index') }}" class="user-form">
            <div class="field" style="max-width: 300px;">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado" onchange="this.form.submit()">
                    <option value="">Todas</option>
                    <option value="Pendiente" {{ $estado === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="Gestionada" {{ $estado === 'Gestionada' ? 'selected' : '' }}>Gestionada</option>
                </select>
            </div>
        </form>

        <p class="mt-4">Novedades encontradas: <strong>{{ $novedades->count() }}</strong></p>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Serial</th>
                    <th>Puesto actual</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Reportó</th>
                    <th>Estado</th>
                    @if($puedeGestionar)
                        <th>Acción</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($novedades as $n)
                    <tr>
                        <td>{{ $n->fecha ? \Carbon\Carbon::parse($n->fecha)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $n->serial }}</td>
                        <td>{{ $n->puesto ?? '-' }}</td>
                        <td>{{ $n->tipo ?? '-' }}</td>
                        <td>{{ $n->descripcion }}</td>
                        <td>{{ trim($n->nombres . ' ' . $n->apellido) }}</td>
                        <td>
                            @if($n->estado === 'Gestionada')
                                <span style="color: green;">Gestionada</span>
                            @else
                                <span style="color: #b7791f;">{{ $n->estado }}</span>
                            @endif
                        </td>
                        @if($puedeGestionar)
                            <td>
                                @if($n->estado !== 'Gestionada')
                                    <form action="{{ route('novedad.gestionar', $n->id_novedad) }}" method="post" style="margin: 0;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-guardar" style="padding: 4px 14px; font-size: 14px;">Marcar gestionada</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $puedeGestionar ? 8 : 7 }}" class="text-center">No hay novedades</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
