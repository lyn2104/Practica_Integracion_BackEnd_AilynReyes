<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\response;

class CategoriaController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Categoria::query()
        ->withCount('productos')
        ->orderBy('id', 'desc')
        ->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validacion de datos de entrada
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias',
            'descripcion' => 'nullable|string',
            'activa' => 'boolean',
        ]);
            //crear registro de la table de la base de datos
            $categoria = Categoria::create($data);
    
            return response()->json($categoria, \Illuminate\Http\Response::HTTP_CREATED);


    }

        /**
     * Display the specified resource.
     */
public function show(string $id)
{
    // Buscar la categoría por ID
    $categoria = Categoria::findOrFail($id);

    // Cargar la relación 'productos'
    return $categoria->load('productos');
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    // Buscar la categoría por ID
    $categoria = Categoria::findOrFail($id);

    // Validar los datos
    $data = $request->validate([
        'nombre' => 'required|string|max:255|unique:categorias,nombre,'.$categoria->id,
        'descripcion' => 'nullable|string',
        'activa' => 'boolean',
    ]);        

    // Actualizar la categoría
    $categoria->update($data);
    return response()->json($categoria);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        //
        $categoria->delete();
        return response()->json(null, \Illuminate\Http\Response::HTTP_NO_CONTENT);
 }
}
