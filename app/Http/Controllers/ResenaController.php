<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resena;
use App\Models\Usuario;
use App\Models\Vehiculo;

class ResenaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $resenas = Resena::with(['usuario', 'vehiculo'])->get();
        return view('resenas.index', compact('resenas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::all();
        return view('resenas.create', compact('usuarios', 'vehiculos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'id_usuario'   => 'required|exists:usuarios,id_usuario',
            'id_vehiculo'  => 'required|exists:vehiculos,id_vehiculo',
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario'   => 'nullable|string',
        ]);

        Resena::create([
            'id_usuario'   => $request->id_usuario,
            'id_vehiculo'  => $request->id_vehiculo,
            'calificacion' => $request->calificacion,
            'comentario'   => $request->comentario,
            'fecha'        => now(),
        ]);

        return redirect()->route('resenas.index')->with('success', 'Reseña creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $resena = Resena::with(['usuario', 'vehiculo'])->findOrFail($id);
        return view('resenas.show', compact('resena'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $resena    = Resena::findOrFail($id);
        $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::all();
        return view('resenas.edit', compact('resena', 'usuarios', 'vehiculos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $resena = Resena::findOrFail($id);

        $request->validate([
            'id_usuario'   => 'required|exists:usuarios,id_usuario',
            'id_vehiculo'  => 'required|exists:vehiculos,id_vehiculo',
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario'   => 'nullable|string',
        ]);

        $resena->update($request->only(['id_usuario', 'id_vehiculo', 'calificacion', 'comentario']));
        return redirect()->route('resenas.index')->with('success', 'Reseña actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Resena::findOrFail($id)->delete();
        return redirect()->route('resenas.index')->with('success', 'Reseña eliminada correctamente');
    }
}
