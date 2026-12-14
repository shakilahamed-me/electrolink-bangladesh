<?php

namespace App\Repositories;

use App\Interfaces\DashboardInterface;
use App\Models\Product;

class DashboardRepository implements DashboardInterface
{
    protected $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function products()
    {
        return $this->product->whereNull('deleted_at');
    }
}
