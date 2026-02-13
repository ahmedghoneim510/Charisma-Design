<?php

namespace App\Models;

use App\Entities\Casting\ProductCastingTraits;
use App\Entities\Relations\ProductRelations;
use App\Entities\Scopes\ProductScopes;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use ModelTrait, HasUuids, SoftDeletes, ProductScopes, ProductRelations, ProductCastingTraits, HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'sku',
        'name',
        'description',
        'price',
        'stock_quantity',
        'low_stock_threshold',
        'status',
    ];
}
