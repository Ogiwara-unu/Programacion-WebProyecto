<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Compra;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pagos = Pago::with('compra')->get();
        return view('pagos.index', compact('pagos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $compras = Compra::with('usuario')->get();
        return view('pagos.create', compact('compras'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_compra'    => 'required|exists:compras,id_compra',
            'metodo_pago'  => 'required|string|max:50',
            'monto'        => 'required|numeric',
            'estado'       => 'required|string|max:50',
        ]);

        Pago::create([
            'id_compra'   => $request->id_compra,
            'metodo_pago' => $request->metodo_pago,
            'monto'       => $request->monto,
            'fecha_pago'  => now(),
            'estado'      => $request->estado,
        ]);

        // Actualizar estado de compra en cascada
        Compra::findOrFail($request->id_compra)->update(['estado' => 'pagado']);

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pago = Pago::with('compra')->findOrFail($id);
        return view('pagos.show', compact('pago'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pago    = Pago::findOrFail($id);
        $compras = Compra::all();
        return view('pagos.edit', compact('pago', 'compras'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $pago = Pago::findOrFail($id);

        $request->validate([
            'id_compra'   => 'required|exists:compras,id_compra',
            'metodo_pago' => 'required|string|max:50',
            'monto'       => 'required|numeric',
            'estado'      => 'required|string|max:50',
        ]);

        $pago->update($request->only(['id_compra', 'metodo_pago', 'monto', 'estado']));
        return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Pago::findOrFail($id)->delete();
        return redirect()->route('pagos.index')->with('success', 'Pago eliminado correctamente');
    }
}
