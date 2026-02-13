<?php

namespace App\Repository;

interface ProductRepositoryInterface extends RepositoryInterface
{
        public function getLowStockProducts();
}
