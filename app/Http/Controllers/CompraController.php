<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Usuario;
use App\Models\Vehiculo;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compras = Compra::with(['usuario', 'vehiculo'])->get();
        return view('compras.index', compact('compras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::where('estado', 'disponible')->get();
        return view('compras.create', compact('usuarios', 'vehiculos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'id_usuario'   => 'required|exists:usuarios,id_usuario',
            'id_vehiculo'  => 'required|exists:vehiculos,id_vehiculo',
            'precio_final' => 'required|numeric',
            'estado'       => 'required|in:pendiente,pagado,cancelado',
        ]);

        $compra = Compra::create([
            'id_usuario'   => $request->id_usuario,
            'id_vehiculo'  => $request->id_vehiculo,
            'precio_final' => $request->precio_final,
            'fecha_compra' => now(),
            'estado'       => $request->estado,
        ]);

        // Actualizar estado del vehículo en cascada
        if ($request->estado === 'pagado') {
            Vehiculo::findOrFail($request->id_vehiculo)->update(['estado' => 'vendido']);
        }

        return redirect()->route('compras.index')->with('success', 'Compra registrada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $compra = Compra::with(['usuario', 'vehiculo', 'pagos'])->findOrFail($id);
        return view('compras.show', compact('compra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $compra    = Compra::findOrFail($id);
        $usuarios  = Usuario::all();
        $vehiculos = Vehiculo::all();
        return view('compras.edit', compact('compra', 'usuarios', 'vehiculos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $compra = Compra::findOrFail($id);

        $request->validate([
            'id_usuario'   => 'required|exists:usuarios,id_usuario',
            'id_vehiculo'  => 'required|exists:vehiculos,id_vehiculo',
            'precio_final' => 'required|numeric',
            'estado'       => 'required|in:pendiente,pagado,cancelado',
        ]);

        $compra->update($request->only(['id_usuario', 'id_vehiculo', 'precio_final', 'estado']));

        // Actualizar estado del vehículo en cascada
        if ($request->estado === 'pagado') {
            Vehiculo::findOrFail($request->id_vehiculo)->update(['estado' => 'vendido']);
        } elseif ($request->estado === 'cancelado') {
            Vehiculo::findOrFail($request->id_vehiculo)->update(['estado' => 'disponible']);
        }

        return redirect()->route('compras.index')->with('success', 'Compra actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $compra = Compra::findOrFail($id);
        // Liberar el vehículo si se elimina la compra
        Vehiculo::findOrFail($compra->id_vehiculo)->update(['estado' => 'disponible']);
        $compra->delete();
        return redirect()->route('compras.index')->with('success', 'Compra eliminada correctamente');
    }
}
