@extends('layouts.menu')

@section('title', 'SIRA - Nueva Revista')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Nueva Revista</h1>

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

        <form class="user-form" action="{{ route('revista.store', $arma->idArma) }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-row form-row--dos">
                <div class="field">
                    <label>Serial:</label>
                    <input type="text" value="{{ $arma->serial }}" readonly>
                </div>
                <div class="field">
                    <label>Tipo de arma:</label>
                    <input type="text" value="{{ $arma->tipo ?? '-' }} - {{ $arma->calibre }}" readonly>
                </div>
            </div>

            <div class="form-row form-row--dos">
                <div class="field">
                    <label>Cliente:</label>
                    <input type="text" value="{{ $arma->cliente }}" readonly>
                </div>
                <div class="field">
                    <label>Puesto:</label>
                    <input type="text" value="{{ $arma->puesto }}" readonly>
                </div>
            </div>

            <div class="form-row form-row--dos">
                <fieldset class="field-group">
                    <legend>Aseo del arma:</legend>
                    <div class="radio-options">
                        <label class="radio-option"><input type="radio" name="aseo_arma" value="SI" {{ old('aseo_arma') === 'SI' ? 'checked' : '' }} required> Sí</label>
                        <label class="radio-option"><input type="radio" name="aseo_arma" value="NO" {{ old('aseo_arma') === 'NO' ? 'checked' : '' }}> No</label>
                    </div>
                </fieldset>

                <fieldset class="field-group">
                    <legend>Munición completa:</legend>
                    <div class="radio-options">
                        <label class="radio-option"><input type="radio" name="municion" value="SI" {{ old('municion') === 'SI' ? 'checked' : '' }} required> Sí</label>
                        <label class="radio-option"><input type="radio" name="municion" value="NO" {{ old('municion') === 'NO' ? 'checked' : '' }}> No</label>
                    </div>
                </fieldset>
            </div>

            <div class="field">
                <label for="observaciones">Observaciones:</label>
                <input type="text" id="observaciones" name="observaciones" maxlength="100" autocomplete="off"
                       placeholder="Opcional (máx. 100 caracteres)" value="{{ old('observaciones') }}">
            </div>

            <div class="field">
                <span class="field-label">Impronta (foto):</span>
                <input type="file" id="impronta" name="impronta" accept="image/*" capture="environment" class="visually-hidden">
                <label for="impronta" class="btn-camara">📷 Tomar o subir foto</label>
                <small id="nombreArchivo" style="color: #5a6f94;"></small>
            </div>

            <div class="form-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn-guardar">Guardar</button>
                <a href="{{ route('revista.index') }}" class="btn-guardar" style="background-color: #718096; text-decoration: none;">Cancelar</a>
            </div>
        </form>

    </div>
</div>

<script>
    document.getElementById('impronta').addEventListener('change', function () {
        document.getElementById('nombreArchivo').textContent = this.files.length ? this.files[0].name : '';
    });
</script>

@endsection
