<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Tarifas;
use App\Models\Tarifa;
use App\Models\Color;
use Illuminate\Validation\Rule;

class TarifasController extends Controller
{
    public function index()
    {
        return view('tarifas.index', [
            'tarifas' => Tarifa::orderBy('id')->get(),
            'colors' => Color::all(),
        ]);
    }

    public function create()
    {
        return view('tarifas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:2', 'unique:tarifas,talla'],
            'precio' => ['required', 'numeric', 'gt:0'],
        ]);

        Tarifa::create($datos);

        return redirect()->route('tarifas');
    }

    public function edit(Tarifa $tarifa)
    {
        return view('tarifas.edit', [
            'tarifa' => $tarifa,
        ]);
    }

    public function update(Request $request, Tarifa $tarifa)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:2',
                Rule::unique('tarifas', 'talla')->ignore($tarifa->id),
            ],
            'precio' => ['required', 'numeric', 'gt:0'],

        ]);

        $tarifa->update($datos);
        return redirect()->route('tarifas');
    }

    public function destroy(Tarifa $tarifa)
    {
        $tarifa->delete();
        return redirect()->route('tarifas');
    }
}
