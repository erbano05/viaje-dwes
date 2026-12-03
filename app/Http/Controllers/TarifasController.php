<?php

namespace App\Http\Controllers;

use App\Classes\Tarifas;
use Illuminate\Http\Request;

class TarifasController extends Controller {
    function index() {
        return view('tarifas.index', [
            'tarifas' => Tarifas::lista()
        ]);
    }
}
