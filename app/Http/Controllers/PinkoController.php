<?php

namespace App\Http\Controllers;

use App\Models\Pinko;
use App\Models\Dueno;
use App\Models\Delito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PinkoController extends Controller
{
    public function index()
    {
        $pinkos = Pinko::orderBy('id', 'desc')->paginate(5);
        return view('pinkos.index', compact('pinkos'));
    }

    public function create()
    {
        $duenos = Dueno::all();
        $delitos = Delito::all();
        return view('pinkos.create', compact('duenos', 'delitos'));
    }

    public function store(Request $request)
    {
        $datos = $request->except('delitos');

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('uploads', 'public');
        }

        $pinko = Pinko::create($datos);
        $pinko->delitos()->attach($request->delitos);

        return redirect('/pinkos')->with('success', 'Pinko agregado correctamente');
    }

    public function show(Pinko $pinko)
    {
        return view('pinkos.show', compact('pinko'));
    }

    public function edit(Pinko $pinko)
    {
        $duenos = Dueno::all();
        $delitos = Delito::all();
        return view('pinkos.edit', compact('pinko', 'duenos', 'delitos'));
    }

    public function update(Request $request, Pinko $pinko)
    {
        $datos = $request->except('delitos');

        if ($request->hasFile('imagen')) {
            if ($pinko->imagen) {
                Storage::disk('public')->delete($pinko->imagen);
            }
            $datos['imagen'] = $request->file('imagen')->store('uploads', 'public');
        }

        $pinko->update($datos);
        $pinko->delitos()->sync($request->delitos);

        return redirect('/pinkos')->with('success', 'Pinko editado correctamente');
    }

    public function destroy(Pinko $pinko)
    {
        if ($pinko->imagen) {
            Storage::disk('public')->delete($pinko->imagen);
        }
        $pinko->delete();
        
        return redirect('/pinkos')->with('success', 'Pinko eliminado correctamente');
    }
}