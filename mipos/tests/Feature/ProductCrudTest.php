<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_api_is_protected_and_paginated(): void
    {
        $this->getJson('/api/productos')->assertUnauthorized();

        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        Product::factory()->create(['nombre' => 'Café molido', 'unidad_medida' => 'caja']);

        $this->getJson('/api/productos?q=Café&unidad_medida=caja')
            ->assertOk()
            ->assertJsonPath('data.0.nombre', 'Café molido')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_web_listing_searches_filters_and_preserves_pagination(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        Product::factory()->count(16)->create([
            'unidad_medida' => 'caja',
            'nombre' => 'Producto filtrable',
        ]);
        Product::factory()->create([
            'unidad_medida' => 'litro',
            'nombre' => 'Producto excluido',
        ]);

        $response = $this->get('/productos?q=filtrable&unidad_medida=caja&page=2');
        $paginator = $response->viewData('productos');

        $response->assertOk()
            ->assertSee('Producto filtrable')
            ->assertDontSee('Producto excluido')
            ->assertSee('page=1')
            ->assertSee('unidad_medida=caja');
        $this->assertSame(10, $paginator->perPage());
        $this->assertSame(2, $paginator->currentPage());
        $this->assertCount(6, $paginator->items());
    }

    public function test_api_pagination_returns_at_most_ten_products(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        Product::factory()->count(11)->create();

        $this->getJson('/api/productos?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_web_product_creation_validates_and_persists(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/productos/create')
            ->assertOk()
            ->assertSee('action="'.route('productos.store').'"', false)
            ->assertDontSee('action="/api/productos"', false);

        $this->from('/productos/create')
            ->post('/productos', [
                'nombre' => '',
                'codigo' => 'P-001',
                'descripcion' => 'Descripción',
                'unidad_medida' => 'unidad',
            ])
            ->assertRedirect('/productos/create')
            ->assertSessionHasErrors('nombre');

        $this->post('/productos', [
            'nombre' => 'Producto guardado',
            'codigo' => 'P-001',
            'descripcion' => 'Descripción',
            'unidad_medida' => 'unidad',
        ])->assertRedirect(route('productos.index'));

        $this->assertDatabaseHas('productos', [
            'codigo' => 'P-001',
            'nombre' => 'Producto guardado',
            'created_by' => $user->id,
        ]);

        $product = Product::where('codigo', 'P-001')->firstOrFail();
        $this->get('/productos')
            ->assertOk()
            ->assertSee('Editar')
            ->assertSee('Eliminar');

        $this->delete(route('productos.destroy', $product))
            ->assertRedirect(route('productos.index'));
        $this->assertSoftDeleted('productos', ['id' => $product->id]);
    }

    public function test_product_audit_and_soft_delete_use_authenticated_actor(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create();
        $this->assertSame($user->id, $product->created_by);

        $product->update(['nombre' => 'Actualizado']);
        $this->assertSame($user->id, $product->fresh()->updated_by);

        $product->delete();
        $this->assertNotNull($product->fresh()->deleted_at);
        $this->assertSame($user->id, $product->fresh()->deleted_by);
    }

    public function test_database_seeder_creates_ten_products(): void
    {
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder']);

        $this->assertDatabaseCount('productos', 10);
        $this->assertDatabaseHas('users', ['email' => 'isc305@example.com']);
    }
}
