# Product API Testing - Complete Coverage

## Single Test File: ProductApiTest.php

**One comprehensive file testing ALL product API endpoints**  
✅ 16 tests covering all 7 endpoints  
✅ Uses `RefreshDatabase` for clean state  
✅ Tests both success and error scenarios

---

## API Endpoints Covered (100%)

| #   | Endpoint                   | Method | Tests | Status Codes  |
| --- | -------------------------- | ------ | ----- | ------------- |
| 1   | `/api/products`            | GET    | 2     | 200           |
| 2   | `/api/products/{id}`       | GET    | 2     | 200, 404      |
| 3   | `/api/products`            | POST   | 2     | 201, 422      |
| 4   | `/api/products/{id}`       | PUT    | 2     | 200, 404      |
| 5   | `/api/products/{id}`       | DELETE | 2     | 200, 404      |
| 6   | `/api/products/low-stock`  | GET    | 2     | 200           |
| 7   | `/api/products/{id}/stock` | POST   | 4     | 200, 422, 404 |

**Total: 16 tests** 🎯

---

## What Each Endpoint Tests

### 1️⃣ List Products - `GET /api/products`

```php
✅ Returns 200 with products list
✅ Works with pagination (per_page, page, order_by)
```

### 2️⃣ Show Product - `GET /api/products/{id}`

```php
✅ Returns 200 with product details
✅ Returns 404 for non-existent product
```

### 3️⃣ Create Product - `POST /api/products`

```php
✅ Returns 201 when created successfully
✅ Returns 422 for validation errors
```

### 4️⃣ Update Product - `PUT /api/products/{id}`

```php
✅ Returns 200 when updated successfully
✅ Returns 404 for non-existent product
```

### 5️⃣ Delete Product - `DELETE /api/products/{id}`

```php
✅ Returns 200 and soft deletes
✅ Returns 404 for non-existent product
```

### 6️⃣ Low Stock - `GET /api/products/low-stock`

```php
✅ Returns 200 with low stock products
✅ Returns empty list when none
```

### 7️⃣ Adjust Stock - `POST /api/products/{id}/stock`

```php
✅ Returns 200 when incrementing
✅ Returns 200 when decrementing
✅ Returns 422 when decrementing below zero
✅ Returns 404 for non-existent product
```

---

## Running Tests

```bash
# Run all product API tests
php artisan test tests/Feature/ProductApiTest.php

# Or with Pest
./vendor/bin/pest tests/Feature/ProductApiTest.php

# Run specific test
./vendor/bin/pest --filter="can increment product stock"

# Run all tests in project
php artisan test
```

---

## Database Setup

### Create Test Database

```sql
CREATE DATABASE laravel_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Configuration

- **Environment**: `.env.testing`
- **Database**: `laravel_test`
- **Auto Migration**: via `RefreshDatabase`
- **Auto Cleanup**: Automatic rollback after each test

---

## Test Features

| Feature                   | Status |
| ------------------------- | ------ |
| Happy Path (Success)      | ✅     |
| Error Handling (404, 422) | ✅     |
| Database Assertions       | ✅     |
| JSON Structure Validation | ✅     |
| Soft Delete Verification  | ✅     |
| Stock Increment/Decrement | ✅     |
| Pagination Support        | ✅     |
| Validation Errors         | ✅     |

---

## Status Codes Tested

| Code | Type             | Used In                        |
| ---- | ---------------- | ------------------------------ |
| 200  | OK               | GET, PUT, DELETE, POST (stock) |
| 201  | Created          | POST (create)                  |
| 404  | Not Found        | All endpoints with {id}        |
| 422  | Validation Error | POST, stock adjust             |

---

## Quick Start

```bash
# 1. Create test database
mysql -u root -p -e "CREATE DATABASE laravel_test;"

# 2. Run tests
php artisan test tests/Feature/ProductApiTest.php
```

**That's it! All product endpoints are covered.** ✅
