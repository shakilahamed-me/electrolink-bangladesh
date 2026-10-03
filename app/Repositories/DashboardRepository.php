<?php

namespace App\Repositories;

use App\Interfaces\DashboardInterface;
use App\Models\Customer;
use App\Models\Product;

class DashboardRepository implements DashboardInterface
{
    protected  $customer, $order, $product;

    public function __construct(
        Customer $customer,
        Product $product
        )
    {
        $this->customer = $customer;
        $this->product = $product;
    }



    public function activeCustomers()
    {
        return $this->customer->whereNull('deleted_at')->where('status', 'Active');
    }

    public function inactiveCustomers()
    {
        return $this->customer->whereNull('deleted_at')->where('status', 'Inactive');
    }

    public function products()
    {
        return $this->product->whereNull('deleted_at');
    }
}
