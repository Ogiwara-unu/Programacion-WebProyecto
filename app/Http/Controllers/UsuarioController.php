<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'nombre'       => 'required|string|max:100',
            'email'        => 'required|email|unique:usuarios,email',
            'password'     => 'required|min:6',
            'telefono'     => 'nullable|string|max:20',
            'tipo_usuario' => 'required|in:cliente,vendedor,admin',
        ]);

        Usuario::create([
            'nombre'         => $request->nombre,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'telefono'       => $request->telefono,
            'fecha_registro' => now(),
            'tipo_usuario'   => $request->tipo_usuario,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $usuario = Usuario::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre'       => 'required|string|max:100',
            'email'        => 'required|email|unique:usuarios,email,' . $id . ',id_usuario',
            'telefono'     => 'nullable|string|max:20',
            'tipo_usuario' => 'required|in:cliente,vendedor,admin',
        ]);

        $datos = $request->only(['nombre', 'email', 'telefono', 'tipo_usuario']);
        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Usuario::findOrFail($id)->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }
}
