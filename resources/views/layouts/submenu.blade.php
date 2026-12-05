@extends('layouts.menu')

@section('title', 'SIRA - ' . $titulo)

@section('content')

<div class="efforts">

    <h1>{{ $titulo }}</h1>

    <div class="menu-cards">
        @foreach($tarjetas as $t)
            <a href="{{ $t[2] }}" class="menu-card">
                <img src="{{ asset('img/' . $t[1]) }}" class="icon" alt="{{ $t[0] }}"
                     onerror="this.onerror=null;this.src='{{ asset('img/logoblanco.jpg') }}'">
                {{ $t[0] }}
            </a>
        @endforeach
    </div>

</div>

@endsection
