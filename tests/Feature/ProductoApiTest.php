<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    /*Funcion para agregar un Producto */
    public function test_agregar_producto()
    {
        $categoria = Categoria::factory()->create();

        $datos = [
            'categoria_id'    => $categoria->id,
            'nombre'          => 'Producto Test',
            'sku'             => 'SKU-001',
            'precio'          => 2.00,
            'stock'           => 100,
            'activo'          => true
        ];

        $response = $this->postJson('/api/guardar-producto', $datos);
        $response->assertStatus(201);
        $this->assertDatabaseHas('productos', ['nombre' => 'Producto Test']);
    }

       /*Funcion para conaultar productos */
    public function test_consultar_todos_los_productos()
    {
        $categoria = Categoria::factory()->create();
        Producto::factory()->count(3)->create(['categoria_id' => $categoria->id]);
        $response = $this->getJson('/api/todos-los-productos');
        $response->assertStatus(200);
        $this->assertCount(3, $response->json()['data']);
    }

    
    /*Funcion para eliminar un producto */
    public function test_eliminar_categoria()
    {
        $categoria = Categoria::factory()->create();
        $producto = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $response = $this->deleteJson("/api/producto/{$producto->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
 }
}