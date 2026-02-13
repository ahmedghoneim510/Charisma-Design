<?php


namespace App\Services\Api\Product;
use App\Enum\StockAction;
use App\Events\ProductLowStockAlert;
use App\Repository\ProductRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    protected const CACHE_TTL = 3600;
    protected const CACHE_PREFIX = 'products';
    protected const CACHE_KEY_LOW_STOCK = 'products_low_stock';

    public function __construct(protected ProductRepositoryInterface $productRepository)
    {
    }


    public function getAllProducts(int $perPage = 10, int $page = 1, string $orderBy = 'ASC')
    {
        $cacheKey = sprintf('%s:list:page_%s:per_%s:order_%s',
            self::CACHE_PREFIX, $page, $perPage, strtolower($orderBy));

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($perPage, $orderBy) {
            return $this->productRepository->paginate($perPage, [], $orderBy);
        });
    }

    public function getProductById($id)
    {
        $cacheKey = sprintf('%s:item:%s', self::CACHE_PREFIX, $id);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($id) {
            return $this->productRepository->getById($id);
        });
    }

    public function createProduct(array $data)
    {
        $product = $this->productRepository->create($data);
        $this->clearProductCache();
        return $product;
    }

    public function updateProduct($id, array $data)
    {
        $product = $this->productRepository->updateAndReturn($id, $data);
        $this->clearProductCache($id);
        return $product;
    }

    public function deleteProduct($id)
    {
        $result = $this->productRepository->delete($id);
        $this->clearProductCache($id);
        return $result;
    }

    /**
     * @throws \Exception
     */
    public function adjustStock($id, $data)
    {
        $quantity = $data['quantity'];$type = $data['type'];
        $product = $this->getProductById($id);

        $previousStock = $product->stock_quantity;
        $newQuantity = $type === StockAction::INCREMENT
            ? $product->stock_quantity + $quantity
            : $product->stock_quantity - $quantity;

        if ($newQuantity < 0) {
            throw new Exception(__('Insufficient stock quantity'));
        }

        $this->productRepository->update($id, ['stock_quantity' => $newQuantity]);
        $this->clearProductCache($id);

        $updatedProduct = $this->getProductById($id);
        if ($previousStock >= $product->low_stock_threshold && $newQuantity < $product->low_stock_threshold) {
            $updatedProduct = $this->getProductById($id);
            ProductLowStockAlert::dispatch($updatedProduct, $previousStock, $newQuantity);
        }

        return $updatedProduct;
    }


    public function getLowStockProducts()
    {
        return Cache::remember(self::CACHE_KEY_LOW_STOCK, self::CACHE_TTL, function () {
            return $this->productRepository->getLowStockProducts();
        });
    }


    protected function clearProductCache($productId = null): void
    {
        Cache::forget(self::CACHE_KEY_LOW_STOCK);

        $perPageOptions = [10, 15, 20, 25, 50, 100];
        $orderOptions = ['asc', 'desc'];

        for ($page = 1; $page <= 10; $page++) {
            foreach ($perPageOptions as $perPage) {
                foreach ($orderOptions as $order) {
                    $cacheKey = sprintf('%s:list:page_%s:per_%s:order_%s',
                        self::CACHE_PREFIX, $page, $perPage, $order);
                    Cache::forget($cacheKey);
                }
            }
        }

        if ($productId) {
            $cacheKey = sprintf('%s:item:%s', self::CACHE_PREFIX, $productId);
            Cache::forget($cacheKey);
        }
    }
}
