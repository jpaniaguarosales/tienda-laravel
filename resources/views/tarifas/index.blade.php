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

<br>
<table border=1>
    <tr>
        <th>Colores disponibles</th>
    </tr>
    @foreach ($colors as $c)
    <tr>
        <td>{{ $c->color }}</td>
    </tr>
    @endforeach
</table>
<p>El color no cambia el precio</p>

@endsection
