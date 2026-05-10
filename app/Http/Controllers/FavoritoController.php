<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorito;
use App\Models\Usuario;
use App\Models\Vehiculo;

class FavoritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $favoritos = Favorito::with(['usuario', 'vehiculo'])->get();
        return view('favoritos.index', compact('favoritos')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::all();
        return view('favoritos.create', compact('usuarios', 'vehiculos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario'  => 'required|exists:usuarios,id_usuario',
            'id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'nota'        => 'nullable|string|max:255',
        ]);

        Favorito::create([
            'id_usuario'    => $request->id_usuario,
            'id_vehiculo'   => $request->id_vehiculo,
            'fecha_agregado'=> now(),
            'estado'        => true,
            'nota'          => $request->nota,
        ]);

        return redirect()->route('favoritos.index')->with('success', 'Favorito agregado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $favorito = Favorito::with(['usuario', 'vehiculo'])->findOrFail($id);
        return view('favoritos.show', compact('favorito'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $favorito  = Favorito::findOrFail($id);
        $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::all();
        return view('favoritos.edit', compact('favorito', 'usuarios', 'vehiculos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $favorito = Favorito::findOrFail($id);

        $request->validate([
            'id_usuario'  => 'required|exists:usuarios,id_usuario',
            'id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'nota'        => 'nullable|string|max:255',
        ]);

        $favorito->update($request->only(['id_usuario', 'id_vehiculo', 'estado', 'nota']));
        return redirect()->route('favoritos.index')->with('success', 'Favorito actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Favorito::findOrFail($id)->delete();
        return redirect()->route('favoritos.index')->with('success', 'Favorito eliminado correctamente');
    }
}
