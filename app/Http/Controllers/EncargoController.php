<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncargoController extends Controller {
    function index() {
        return view('encargo.index');
    }
}
