{{-- resources/views/tarifas/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Tarifas')

@section('contenido')
<h2>Tarifas</h2>
<ul>
    @foreach ($tarifas as $t)
    <li>
        {{ $t->nombre }} - {{ number_format($t->precio, 2, ",", "") }} €
    </li>

    @endforeach
</ul>
<p>Colores disponibles:</p>
<br>
<ul>
    @foreach ($colors as $c)
    <li> {{ $c->color }}</li>
    @endforeach
</ul>
<p>El color no cambia el precio</p>

@endsection


