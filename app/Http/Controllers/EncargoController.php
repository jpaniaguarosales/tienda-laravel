<?php

namespace App\Http\Controllers;

use App\Classes\Tarifas;
use Illuminate\Http\Request;
use App\Models\Tarifa;


class EncargoController extends Controller
{
    // GET /encargo -> encargo.crear
    public function create()
    {
        return view('encargo.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'talla' => ['required', 'in:S,M,L,XL'],
            'color' => ['required', 'in:azul,verde,negro'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:4'],
        ]);

        session(['encargo' => $datos]);

        return redirect()->route('encargo.ok');
    }

    // GET /encargo/ok -> encargo.ok
    public function ok()
    {

        $encargo = session('encargo');

        // Si se entra a /encargo/ok siin encargo o tras cerrar el navegador, vuelve al formulario
        if (empty($encargo)) {
            return redirect()->route('encargo.create');
        }

        $tarifas = Tarifa::all();
        $precio = $tarifas[$encargo['talla']];

        //$encargo['base'] = $precio * $encargo['cantidad'];

        return view('encargo.ok', [
            'encargo' => $encargo
        ]);
    }
}
