{{-- resources/views/encargo/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Encargo')

@section('contenido')
<h1>Encargo</h1>

<form method="POST" action="{{ route('encargo.guardar') }}">
    <label for="talla">Talla</label>
    <input type="text" id="talla" placeholder="S, M, L o XL" name="talla" value="{{ old('talla') }}">
    @error('talla')
        <p>{{ $message }}</p>
    @enderror

    <label for="color">Color</label>
    <input type="text" id="color" placeholder="azul, verde o negro" name="color" value="{{ old('color') }}">
    @error('color')
        <p>{{ $message }}</p>
    @enderror

    <label for="cantidad">Cantidad</label>
    <input type="number" id="cantidad" placeholder="De 1 a 4" name="cantidad" value="{{ old('cantidad') }}">
    @error('cantidad')
        <p>{{ $message }}</p>
    @enderror
    <button>Enviar</button>
</form>
@endsection
