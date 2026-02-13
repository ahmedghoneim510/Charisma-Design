<?php

namespace App\Repository\Eloquent;

use App\Models\Product;
use App\Repository\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class ProductRepository extends Repository implements ProductRepositoryInterface
{
    protected Model $model;

    public function __construct( Product $model)
    {
        parent::__construct($model);
    }

    public function getLowStockProducts()
    {
        return $this->model->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->paginate();
    }

}
