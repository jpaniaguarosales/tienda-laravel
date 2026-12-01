{{-- resources/views/encargo/create.blade.php --}}

@extends('layouts.app');

@section('titulo', 'Tarifas');

@section('contenido')
<h2>Encargo de camiseta</h2>
<hr>

<form method="POST" action="{{ route('encargo.guardar') }}">
    @csrf

    <p>Talla <input name="talla" value="{{ old('talla')}}"></p>
    @error('talla')

    <p class="err">{{ $message }}</p>
    @enderror

    <p>Color <input name="color" value="{{ old('color')}}"></p>
    @error('color')

    <p class="err">{{ $message }}</p>
    @enderror

    <p>Cantidad <input name="cantidad" type="number" value="{{ old('cantidad')}}"></p>
    @error('cantidad')

    <p class="err">{{ $message }}</p>
    @enderror

    <button type="submit">Encargar</button>
</form>

@endsection
