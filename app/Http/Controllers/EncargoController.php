<?php

namespace App\Http\Controllers;

use App\Classes\Tarifas;
use Illuminate\Http\Request;

class EncargoController extends Controller {
    function index() {
        return view('encargo.index');
    }

    function create(Request $request) {
        $datos = $request->validate([
            'talla' => ['required', 'in:S,M,L,XL'],
            'color' => ['required', 'in:azul,verde,negro'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:4']
        ]);

        session(['encargo' => $datos]);

        return redirect()->route('encargo.ok');
    }

    function ok() {
        if (null === (session('encargo'))) {
            return redirect()->route('encargo.crear');
        }
        $talla = session('encargo')['talla'];
        $color = session('encargo')['color'];
        $cantidad = session('encargo')['cantidad'];

        $tarifa = Tarifas::lista()[$talla];
        $base = $tarifa['precio'] * $cantidad;

        return view('encargo.ok', ['talla' => $talla, 'color' => $color, 'cantidad' => $cantidad, 'base' => $base]);
    }
}
