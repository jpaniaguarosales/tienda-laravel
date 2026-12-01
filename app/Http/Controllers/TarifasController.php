<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Tarifas;

class TarifasController extends Controller
{
    public function index()
    {
        return view('tarifas.index', [
            'tarifas' => Tarifas::lista(),
            'colores' => Tarifas::colores(),
        ]);
    }
}
