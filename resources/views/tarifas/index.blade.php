{{-- resources/views/tarifas/index.blade.php --}}

@extends('layouts.app');

@section('titulo', 'Tarifas');

@section('contenido')
<h2>Tarifas</h2>
<ul>
    @foreach ($tarifas as $talla => $precio)
    <li>
        {{ $talla }} - {{ number_format($precio, 2, ",", "") }} €
    </li>

    @endforeach
</ul>
<p>Colores disponibles: {{ implode(', ', $colores) }}. El color no cambia el precio</p>

@endsection


