<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedores;

class proveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $proveedores = Proveedores::all();
        return view('proveedores', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rfc' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'email' => 'required|email|unique:proveedores,email',
        ]);

        Proveedores::create([
            'nombre' => $request->nombre,
            'rfc' => $request->rfc,
            'direccion' => $request->direccion,
            'email' => $request->email,
        ]);
        return redirect()->back()->with('success', 'Proveedor agregado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $proveedor = Proveedores::find($id);
        return view('proveedores_modificar', compact('proveedor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rfc' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'email' => 'required|email|unique:proveedores,email,' . $id,
        ]);

        $proveedor = Proveedores::find($id);

        if (!$proveedor) {
            return redirect('proveedores');
        }

        $proveedor->nombre = $request->nombre;
        $proveedor->rfc = $request->rfc;
        $proveedor->direccion = $request->direccion;
        $proveedor->email = $request->email;
        $proveedor->save();

        $proveedores = Proveedores::all();
        return view('proveedores', compact('proveedores'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
