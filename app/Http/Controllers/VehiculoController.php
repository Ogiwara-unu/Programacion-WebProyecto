<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Usuario;
use App\Models\Ubicacion;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehiculos = Vehiculo::with(['vendedor', 'ubicacion'])->get();
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $vendedores = Usuario::all();
        $ubicaciones = Ubicacion::all();
        return view('vehiculos.create', compact('vendedores', 'ubicaciones'));  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'marca'       => 'required|string|max:50',
            'modelo'      => 'required|string|max:50',
            'anio'        => 'required|integer',
            'precio'      => 'required|numeric',
            'id_vendedor' => 'required|exists:usuarios,id_usuario',
            'estado'      => 'required|in:disponible,vendido',
        ]);

        Vehiculo::create([
            'marca'             => $request->marca,
            'modelo'            => $request->modelo,
            'anio'              => $request->anio,
            'precio'            => $request->precio,
            'descripcion'       => $request->descripcion,
            'id_vendedor'       => $request->id_vendedor,
            'id_ubicacion'      => $request->id_ubicacion,
            'estado'            => $request->estado,
            'fecha_publicacion' => now(),
        ]);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehiculo = Vehiculo::with(['vendedor', 'ubicacion', 'imagenes', 'resenas'])->findOrFail($id);
        return view('vehiculos.show', compact('vehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehiculo    = Vehiculo::findOrFail($id);
        $vendedores  = Usuario::all();
        $ubicaciones = Ubicacion::all();
        return view('vehiculos.edit', compact('vehiculo', 'vendedores', 'ubicaciones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $vehiculo = Vehiculo::findOrFail($id);

        $request->validate([
            'marca'       => 'required|string|max:50',
            'modelo'      => 'required|string|max:50',
            'anio'        => 'required|integer',
            'precio'      => 'required|numeric',
            'id_vendedor' => 'required|exists:usuarios,id_usuario',
            'estado'      => 'required|in:disponible,vendido',
        ]);

        $vehiculo->update($request->only([
            'marca', 'modelo', 'anio', 'precio', 'descripcion',
            'id_vendedor', 'id_ubicacion', 'estado'
        ]));

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         Vehiculo::findOrFail($id)->delete();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente');
    }
}
