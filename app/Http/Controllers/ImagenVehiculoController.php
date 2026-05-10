<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImagenVehiculo;
use App\Models\Vehiculo;

class ImagenVehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $imagenes = ImagenVehiculo::with('vehiculo')->get();
        return view('imagenes.index', compact('imagenes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehiculos = Vehiculo::all();
        return view('imagenes.create', compact('vehiculos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'url_imagen'  => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'orden'       => 'nullable|integer',
        ]);

        ImagenVehiculo::create([
            'id_vehiculo'  => $request->id_vehiculo,
            'url_imagen'   => $request->url_imagen,
            'descripcion'  => $request->descripcion,
            'orden'        => $request->orden ?? 0,
            'fecha_subida' => now(),
        ]);

        return redirect()->route('imagenes.index')->with('success', 'Imagen agregada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $imagen = ImagenVehiculo::with('vehiculo')->findOrFail($id);
        return view('imagenes.show', compact('imagen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $imagen    = ImagenVehiculo::findOrFail($id);
        $vehiculos = Vehiculo::all();
        return view('imagenes.edit', compact('imagen', 'vehiculos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $imagen = ImagenVehiculo::findOrFail($id);

        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'url_imagen'  => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'orden'       => 'nullable|integer',
        ]);

        $imagen->update($request->only(['id_vehiculo', 'url_imagen', 'descripcion', 'orden']));
        return redirect()->route('imagenes.index')->with('success', 'Imagen actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ImagenVehiculo::findOrFail($id)->delete();
        return redirect()->route('imagenes.index')->with('success', 'Imagen eliminada correctamente');
    }
}
