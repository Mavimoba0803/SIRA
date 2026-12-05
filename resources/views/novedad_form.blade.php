@extends('layouts.menu')

@section('title', 'SIRA - Registrar Novedad')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Registrar Novedad</h1>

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

        <form class="user-form" action="{{ route('novedad.store') }}" method="post">
            @csrf

            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="id_Arma">Arma:</label>
                    <select id="id_Arma" name="id_Arma" required>
                        <option value="" disabled {{ old('id_Arma') ? '' : 'selected' }}>Seleccione un arma</option>
                        @foreach($armas as $a)
                            <option value="{{ $a->idArma }}" {{ old('id_Arma') == $a->idArma ? 'selected' : '' }}>
                                {{ $a->serial }} - {{ $a->puesto }} ({{ $a->cliente }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="idTipo_novedad">Tipo de novedad:</label>
                    <select id="idTipo_novedad" name="idTipo_novedad" required>
                        <option value="" disabled {{ old('idTipo_novedad') ? '' : 'selected' }}>Seleccione un tipo</option>
                        @foreach($tipos as $t)
                            <option value="{{ $t->idTipo_novedad }}" {{ old('idTipo_novedad') == $t->idTipo_novedad ? 'selected' : '' }}>
                                {{ $t->nombre_Tiponovedad }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="descripcion">Descripción (por ejemplo: "Cambiar el arma al puesto Recepción"):</label>
                <textarea id="descripcion" name="descripcion" rows="4" maxlength="200" required
                          style="border: 1.5px solid #1a3e7b; padding: 8px; width: 100%; font-family: Arial, sans-serif; color: #1a3e7b;">{{ old('descripcion') }}</textarea>
            </div>

            <div class="form-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn-guardar">Guardar</button>
                <a href="{{ route('novedad.index') }}" class="btn-guardar" style="background-color: #718096; text-decoration: none;">Cancelar</a>
            </div>
        </form>

    </div>
</div>

@endsection
