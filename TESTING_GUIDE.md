# Product Testing Structure Guide

## Testing Strategy Overview

### 1. Service Layer Tests (Business Logic)
**Purpose**: Test business logic, data manipulation, and caching  
**File**: `tests/Feature/ProductTest.php`  
**Uses**: `RefreshDatabase` trait to reset database after each test

### 2. API Endpoint Tests (HTTP Layer)
**Purpose**: Test HTTP responses, status codes, and JSON structure  
**File**: `tests/Feature/ProductApiTest.php`  
**Uses**: `RefreshDatabase` trait + HTTP assertions

---

## Test Structure for Each Function

### Example Test Template

```php
test('descriptive test name', function () {
    // 1. ARRANGE - Set up test data
    $product = Product::factory()->create(['name' => 'Test']);
    
    // 2. ACT - Execute the function
    $result = app(ProductService::class)->getProductById($product->id);
    
    // 3. ASSERT - Verify the outcome
    expect($result->name)->toBe('Test');
});
```

---

## Function-by-Function Testing Guide

### 1. getAllProducts() - List Products

#### Service Test
```php
test('service can get all products with pagination', function () {
    // Arrange: Create test products
    Product::factory()->count(5)->create();
    
    // Act: Call service method
    $service = app(ProductService::class);
    $products = $service->getAllProducts(10, 1, 'ASC');
    
    // Assert: Verify results
    expect($products)->not()->toBeNull()
        ->and($products->count())->toBe(5);
});
```

#### API Test
```php
test('api can list all products and returns 200', function () {
    // Arrange
    Product::factory()->count(3)->create();
    
    // Act
    $response = $this->getJson('/api/products');
    
    // Assert
    $response->assertStatus(200)  // Check status code
        ->assertJsonStructure([     // Check JSON structure
            'data' => [
                '*' => ['id', 'sku', 'name', 'price']
            ],
            'message'
        ]);
});
```

**What to Test:**
- ✅ Returns correct number of products
- ✅ Pagination works (page, per_page, order_by)
- ✅ Status code 200
- ✅ JSON structure is correct
- ✅ Caching works (data retrieved from cache on 2nd call)

---

### 2. getProductById() - Show Single Product

#### Service Test
```php
test('service can get single product by id', function () {
    // Arrange
    $product = Product::factory()->create(['name' => 'Test Product']);
    
    // Act
    $result = app(ProductService::class)->getProductById($product->id);
    
    // Assert
    expect($result->name)->toBe('Test Product')
        ->and($result->id)->toBe($product->id);
});
```

#### API Test
```php
test('api can show single product and returns 200', function () {
    // Arrange
    $product = Product::factory()->create(['name' => 'API Test']);
    
    // Act
    $response = $this->getJson("/api/products/{$product->id}");
    
    // Assert
    $response->assertStatus(200)
        ->assertJsonPath('data.name', 'API Test');
});

test('api returns 404 for non-existent product', function () {
    // Act
    $response = $this->getJson('/api/products/fake-id');
    
    // Assert
    $response->assertStatus(404);
});
```

**What to Test:**
- ✅ Returns correct product
- ✅ Status code 200 for existing product
- ✅ Status code 404 for non-existent product
- ✅ Product data is cached

---

### 3. createProduct() - Create New Product

#### Service Test
```php
test('service can create new product', function () {
    // Arrange
    $data = [
        'sku' => 'TEST-001',
        'name' => 'New Product',
        'price' => 99.99,
        'stock_quantity' => 100,
    ];
    
    // Act
    $product = app(ProductService::class)->createProduct($data);
    
    // Assert
    expect($product->name)->toBe('New Product')
        ->and($product->sku)->toBe('TEST-001')
        ->and('products')->toHaveRecord(['sku' => 'TEST-001']);
});
```

#### API Test
```php
test('api can create product and returns 201', function () {
    // Arrange
    $data = [
        'sku' => 'API-001',
        'name' => 'API Product',
        'price' => 49.99,
        'stock_quantity' => 50,
    ];
    
    // Act
    $response = $this->postJson('/api/products', $data);
    
    // Assert
    $response->assertStatus(201)  // Created status
        ->assertJsonPath('data.sku', 'API-001');
    
    expect('products')->toHaveRecord(['sku' => 'API-001']);
});
```

**What to Test:**
- ✅ Product is created in database
- ✅ Status code 201 (Created)
- ✅ Returns created product data
- ✅ Cache is cleared after creation
- ✅ Validation errors return 422

---

### 4. updateProduct() - Update Existing Product

#### Service Test
```php
test('service can update existing product', function () {
    // Arrange
    $product = Product::factory()->create(['name' => 'Old Name']);
    
    // Act
    $updated = app(ProductService::class)
        ->updateProduct($product->id, ['name' => 'New Name']);
    
    // Assert
    expect($updated->name)->toBe('New Name')
        ->and('products')->toHaveRecord([
            'id' => $product->id, 
            'name' => 'New Name'
        ]);
});
```

#### API Test
```php
test('api can update product and returns 200', function () {
    // Arrange
    $product = Product::factory()->create(['name' => 'Old']);
    
    // Act
    $response = $this->putJson("/api/products/{$product->id}", [
        'name' => 'Updated'
    ]);
    
    // Assert
    $response->assertStatus(200)
        ->assertJsonPath('data.name', 'Updated');
});
```

**What to Test:**
- ✅ Product is updated in database
- ✅ Status code 200
- ✅ Returns updated product data
- ✅ Cache is cleared after update
- ✅ 404 for non-existent product

---

### 5. deleteProduct() - Delete Product

#### Service Test
```php
test('service can delete product', function () {
    // Arrange
    $product = Product::factory()->create();
    
    // Act
    $result = app(ProductService::class)->deleteProduct($product->id);
    
    // Assert
    expect($result)->toBeTrue()
        ->and('products')->toHaveSoftDeleted(['id' => $product->id]);
});
```

#### API Test
```php
test('api can delete product and returns 200', function () {
    // Arrange
    $product = Product::factory()->create();
    
    // Act
    $response = $this->deleteJson("/api/products/{$product->id}");
    
    // Assert
    $response->assertStatus(200);
    expect('products')->toHaveSoftDeleted(['id' => $product->id]);
});
```

**What to Test:**
- ✅ Product is soft deleted
- ✅ Status code 200
- ✅ Cache is cleared after deletion
- ✅ 404 for non-existent product

---

### 6. getLowStockProducts() - Get Low Stock Items

#### Service Test
```php
test('service can get low stock products', function () {
    // Arrange
    Product::factory()->create([
        'stock_quantity' => 5, 
        'low_stock_threshold' => 10
    ]);
    Product::factory()->create([
        'stock_quantity' => 20, 
        'low_stock_threshold' => 10
    ]);
    
    // Act
    $lowStock = app(ProductService::class)->getLowStockProducts();
    
    // Assert
    expect($lowStock->count())->toBe(1);
});
```

#### API Test
```php
test('api can get low stock products and returns 200', function () {
    // Arrange
    Product::factory()->create([
        'stock_quantity' => 3, 
        'low_stock_threshold' => 10
    ]);
    Product::factory()->create([
        'stock_quantity' => 100, 
        'low_stock_threshold' => 10
    ]);
    
    // Act
    $response = $this->getJson('/api/products/low-stock');
    
    // Assert
    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(1);
});
```

**What to Test:**
- ✅ Returns only low stock products
- ✅ Status code 200
- ✅ Correct filtering logic
- ✅ Data is cached

---

## Common Status Codes to Test

| Status Code | Meaning | When to Use |
|-------------|---------|-------------|
| 200 | OK | Successful GET, PUT, DELETE |
| 201 | Created | Successful POST (create) |
| 204 | No Content | Successful DELETE (no body) |
| 400 | Bad Request | Invalid request format |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable | Validation failed |
| 500 | Server Error | Internal error |

---

## RefreshDatabase Trait

```php
uses(RefreshDatabase::class);
```

**What it does:**
- Runs migrations before first test
- Wraps each test in a transaction
- Rolls back after each test
- Keeps database clean between tests

**Benefits:**
- Tests are isolated
- No test data pollution
- No manual cleanup needed
- Fast execution

---

## Running Tests

```bash
# Run all tests
php artisan test

# Run specific file
php artisan test tests/Feature/ProductApiTest.php

# Run with coverage
php artisan test --coverage

# Run with Pest
./vendor/bin/pest

# Run specific test by name
./vendor/bin/pest --filter="api can list all products"
```

---

## Best Practices

1. **One assertion focus per test** - Each test should verify one behavior
2. **Clear test names** - Describe what is being tested
3. **Follow AAA pattern** - Arrange, Act, Assert
4. **Use factories** - Don't manually create test data
5. **Test edge cases** - Not just happy paths
6. **Keep tests fast** - Use transactions, avoid external calls
7. **Test status codes** - Always verify HTTP responses
8. **Test JSON structure** - Verify API response format
