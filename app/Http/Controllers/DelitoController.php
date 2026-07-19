<?php

namespace App\Http\Controllers;

use App\Models\Delito;
use Illuminate\Http\Request;

class DelitoController extends Controller
{
    public function create()
    {
        return view('delitos.create');
    }

    public function store(Request $request)
    {
        Delito::create([
            'nombre' => $request->nombre,
            'gravedad' => $request->gravedad
        ]);
        return redirect('/pinkos/create');
    }
}