<?php

namespace App\Http\Controllers;

use App\Models\Dueno;
use Illuminate\Http\Request;

class DuenoController extends Controller
{
    public function create()
    {
        return view('duenos.create');
    }

    public function store(Request $request)
    {
        Dueno::create([
            'nombre' => $request->nombre,
            'nivel_de_paciencia' => 100 
        ]);
        return redirect('/pinkos/create'); 
    }
}