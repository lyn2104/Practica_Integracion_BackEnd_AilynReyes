<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriaApiTest extends TestCase
{
    use RefreshDatabase;

    /*Funcion para agregar una categoria */
    public function test_agregar_categoria()
    {
        $datos = [
            'nombre' => 'Categoria Test',
            'descripcion' => 'Descripción de prueba',
            'activa' => true
        ];

        $response = $this->postJson('/api/guardar-categoria', $datos);

        $response->assertStatus(201);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Categoria Test']);
    }


    /*Funcion para actualizar una categoria */
    public function test_actualizar_categoria()
    {
        $categoria = Categoria::factory()->create();

        $datosActualizados = [
            'nombre' => 'Categoria Actualizada',
            'descripcion' => 'Descripción actualizada',
            'activa' => false
        ];

        $response = $this->putJson("/api/categoria/{$categoria->id}", $datosActualizados);
        $response->assertStatus(200);
        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'nombre' => 'Categoria Actualizada'
        ]);
    }

    
    /*Funcion para eliminar una categoria */
    public function test_eliminar_categoria()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->deleteJson("/api/categoria/{$categoria->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
 }
}