<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Tarifas;
use App\Models\Tarifa;
use App\Models\Color;

class TarifasController extends Controller
{
    public function index()
    {
        return view('tarifas.index', [
            'tarifas' => Tarifa::orderBy('id')->get(),
            'colors' => Color::all(),
        ]);
    }
}
