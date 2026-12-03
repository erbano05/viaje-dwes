{{-- resources/views/tarifas/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Tarifas')

@section('contenido')
<h1>Tarifas</h1>

<table>
    <tr>
        <th>Talla</th>
        <th>Precio</th>
    </tr>
    @foreach($tarifas as $k => $v)
        <tr>
            <td>{{ $v['talla'] }}</td>
            <td>{{ number_format($v['precio'], 2, ',', '.') }}€</td>
        </tr>
    @endforeach
</table>
<table>
    <tr><th>Colores</th></tr>
    <tr><td>Azul</td></tr>
    <tr><td>Verde</td></tr>
    <tr><td>Negro</td></tr>
</table>
@endsection
