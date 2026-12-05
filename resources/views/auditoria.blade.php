@extends('layouts.menu')

@section('title', 'SIRA - Auditoría')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Gestión de Auditoría</h1>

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

        <form method="get" action="{{ route('auditoria.index') }}" class="user-form">
            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" value="{{ $fecha }}">
                </div>
                <div class="field">
                    <label for="texto">Acción (ej: arma, usuario, novedad):</label>
                    <input type="text" id="texto" name="texto" value="{{ $texto }}" autocomplete="off">
                </div>
            </div>
            <div class="form-actions" style="display: flex; gap: 12px;">
                <button type="submit" class="btn-guardar">Consultar</button>
                <a href="{{ route('auditoria.index') }}" class="btn-guardar" style="background-color: #718096; text-decoration: none;">Limpiar</a>
            </div>
        </form>

        <p class="mt-4">Se muestran los últimos {{ $auditorias->count() }} registros.</p>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                    <th>Usuario</th>
                    <th>Novedad</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditorias as $a)
                    <tr>
                        <td>{{ $a->codigo_auditoria }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->fecha_modificacion)->format('d/m/Y') }}</td>
                        <td>{{ $a->campo_modificado }}</td>
                        <td>{{ trim($a->nombres . ' ' . $a->apellido) ?: '-' }}</td>
                        <td>{{ $a->id_novedad ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay registros de auditoría</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
