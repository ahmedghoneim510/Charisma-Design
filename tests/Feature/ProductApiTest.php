<?php

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

beforeEach(function () {
    Cache::flush();
});



test('can list products with pagination', function () {
    Product::factory()->count(15)->create();

    $response = getJson('/api/products?per_page=5&page=2&order_by=DESC');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data',
            'meta' => [
                'pagination' => [
                    'total',
                    'per_page',
                    'current_page',
                    'last_page',
                    'from',
                    'to'
                ]
            ]
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('meta.pagination.per_page', 5)
        ->assertJsonPath('meta.pagination.current_page', 2)
        ->assertJsonPath('meta.pagination.total', 15);
});

test('can show single product', function () {
    $product = Product::factory()->create(['name' => 'task interview']);

    $response = getJson("/api/products/{$product->id}");

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'task interview');
});

test('returns 404 for not found product', function () {
    $response = getJson('/api/products/task');

    $response->assertStatus(404)
        ->assertJsonStructure(['message']);
});

test('can create product and returns 201', function () {
    $data = [
        'sku' => 'TEST-001',
        'name' => 'New Product',
        'price' => 49.99,
        'stock_quantity' => 50,
    ];

    $response = postJson('/api/products', $data);

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.sku', 'TEST-001')
        ->assertJsonPath('data.name', 'New Product');

    assertDatabaseHas('products', [
        'sku' => 'TEST-001',
        'name' => 'New Product',
    ]);
});

test('returns 422 when creating product with few data', function () {
    $response = postJson('/api/products', [
        'name' => 'New product testing ',
    ]);

    $response->assertStatus(422);
});

test('can update product and returns 200', function () {
    $product = Product::factory()->create(['name' => 'Old Name']);

    $response = putJson("/api/products/{$product->id}", [
        'name' => 'Updated Name'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'Updated Name');
});

test('returns 404 when updating not found product', function () {
    $response = putJson('/api/products/non-id', [
        'name' => 'Test'
    ]);

    $response->assertStatus(404);
});

test('can delete product', function () {
    $product = Product::factory()->create();

    $response = deleteJson("/api/products/{$product->id}");

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['message']);

    assertDatabaseMissing('products', [
       'id' => $product->id,
       'deleted_at' => null
    ]);
});


test('can get low stock products and returns 200', function () {
    Product::factory()->create(['stock_quantity' => 3, 'low_stock_threshold' => 10]);
    Product::factory()->create(['stock_quantity' => 100, 'low_stock_threshold' => 10]);

    $response = getJson('/api/products/low-stock');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data',
            'meta' => [
                'pagination'
            ]
        ])
        ->assertJsonPath('success', true);
});



test('can increment product stock', function () {
    $product = Product::factory()->create(['stock_quantity' => 50]);

    $response = postJson("/api/products/{$product->id}/stock", [
        'type' => 'increment',
        'quantity' => 10
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.stock_quantity', 60);
    assertDatabaseHas('products', [
        'id' => $product->id,
        'stock_quantity' => 60,
    ]);

});


