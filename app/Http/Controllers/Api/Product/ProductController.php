<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Product\AdjustStockRequest;
use App\Http\Requests\Api\Product\ProductRequest;
use App\Http\Requests\Api\Product\UpdateProductRequest;
use App\Http\Resources\Api\Product\ProductResource;
use App\Services\Api\Product\ProductService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductController extends Controller
{
    use ApiResponse;

    public function __construct(protected ProductService $productService)
    {
    }

    public function index()
    {
        $perPage = (int) request('per_page', 10);
        $page = (int) request('page', 1);
        $orderBy = strtoupper(request('order_by', 'ASC'));

        $products = $this->productService->getAllProducts($perPage, $page, $orderBy);

        return $this->paginatedResponse(
            $products,
            __('Products retrieved successfully'),
            200,
            ProductResource::class
        );
    }

    public function show($id)
    {
        try {
            $product = $this->productService->getProductById($id);
            return $this->successResponse(
                ProductResource::make($product),
                __('Product retrieved successfully')
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                __('Product not found'),
                404
            );
        }
    }

    /**
     * Create new product
     */
    public function store(ProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());
        return $this->successResponse(
            ProductResource::make($product),
            __('Product created successfully'),
            201
        );
    }

    public function update(UpdateProductRequest $request, $id)
    {
        try {
            $product = $this->productService->updateProduct($id, $request->validated());
            return $this->successResponse(ProductResource::make($product), __('Product updated successfully'));
        } catch (Exception $e) {
            return $this->errorResponse(
                __('Product not found'),
                404
            );
        }
    }

    public function destroy($id)
    {
        try {
            $this->productService->deleteProduct($id);

            return $this->successResponse(null, __('Product deleted successfully')
            );
        } catch (Exception $e) {
            return $this->errorResponse(__('Product not found'), 404);
        }
    }

    /**
     * Adjust stock (increment/decrement)
     */
    public function adjustStock(AdjustStockRequest $request, $id)
    {
        try {
            $product = $this->productService->adjustStock($id, $request->validated());
            return $this->successResponse(
                ProductResource::make($product),
                __('Stock adjusted successfully')
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                422
            );
        }
    }


    public function lowStock()
    {
        $products = $this->productService->getLowStockProducts();
        return $this->paginatedResponse($products, __('Low stock products retrieved successfully'), 200, ProductResource::class);
    }
}
