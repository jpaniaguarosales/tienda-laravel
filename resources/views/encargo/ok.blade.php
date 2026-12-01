{{-- resources/views/encargo/ok.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Confirmación')

@section('contenido')
<h2>Encargo realizado</h2>

    <p>Talla: {{ $encargo['talla']}}</p>
    <p>Color: {{ $encargo['color']}}</p>
    <p>Cantidad: {{ $encargo['cantidad']}}</p>
    <p>Base: {{ number_format($encargo['base'], 2, ",", "") }} €</p>
@endsection
