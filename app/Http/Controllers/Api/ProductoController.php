<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    /**
     * Mostrar una lista de productos.
     */
    public function index()
    {
        // Retorna los productos con su categoría asociada
        return Producto::query()
            ->with('categoria')
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    /**
     * Almacenar un nuevo producto.
     */
    public function store(Request $request)
    {
        // Validar los datos
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos',
            'sku' => 'nullable|string|max:100|unique:productos',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        // Crear el producto
        $producto = Producto::create($data);

          return response()->json($producto, Response::HTTP_CREATED);
    }

    /**
     * Mostrar un producto específico.
     */
    public function show(string $id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);

        return response()->json($producto);
    }

    /**
     * Actualizar un producto específico.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        // Validar los datos (permitiendo el mismo nombre y sku del propio producto)
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos,nombre,' . $producto->id,
            'sku' => 'nullable|string|max:100|unique:productos,sku,' . $producto->id,
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        // Actualizar el producto
        $producto->update($data);

        return response()->json($producto);
    }

    /**
     * Eliminar un producto.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}

