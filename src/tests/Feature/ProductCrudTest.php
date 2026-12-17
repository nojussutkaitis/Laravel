<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('products');
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 255);
            $table->text('description');
            $table->decimal('price', 8, 2);
            $table->integer('stock');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('products');

        parent::tearDown();
    }

    public function test_product_resource_supports_the_full_crud_flow(): void
    {
        $this->get(route('product.index'))
            ->assertOk()
            ->assertSeeText('No hay productos disponibles.');

        $this->get(route('product.create'))->assertOk();

        $this->post(route('product.store'), [
            'name' => 'Teclado',
            'description' => 'Teclado mecánico',
            'price' => '49.90',
            'stock' => 12,
        ])->assertRedirect(route('product.show', 1));

        $this->assertDatabaseHas('products', [
            'id' => 1,
            'name' => 'Teclado',
            'description' => 'Teclado mecánico',
            'stock' => 12,
        ]);

        $this->get(route('product.index'))
            ->assertOk()
            ->assertSeeText('Teclado');
        $this->get(route('product.show', 1))
            ->assertOk()
            ->assertSeeText('Teclado mecánico');
        $this->get(route('product.edit', 1))->assertOk();

        $this->put(route('product.update', 1), [
            'name' => 'Teclado actualizado',
            'description' => 'Teclado mecánico compacto',
            'price' => '59.90',
            'stock' => 7,
        ])->assertRedirect(route('product.show', 1));

        $this->assertDatabaseHas('products', [
            'id' => 1,
            'name' => 'Teclado actualizado',
            'stock' => 7,
        ]);

        $this->delete(route('product.destroy', 1))
            ->assertRedirect(route('product.index'));

        $this->assertDatabaseMissing('products', ['id' => 1]);
    }
}
