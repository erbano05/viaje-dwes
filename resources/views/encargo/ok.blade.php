{{-- resources/views/encargo/ok.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Encargo')

@section('contenido')
<h1>Encargo</h1>

<ul>
    <li>Talla: {{ $talla }}</li>
    <li>Color: {{ $color }}</li>
    <li>Cantidad: {{ $cantidad }}</li>
    <li>Base: {{ number_format($base, 2, ',', '.') }}€</li>
</ul>
@endsection
