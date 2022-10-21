<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GenerarController extends Controller
{
    public function index() {
        return view('generar');
    }

    public function generar() {
        return view('generarUsuario');
    }
}
