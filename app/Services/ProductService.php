<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\ProductImage;
use App\Models\Product;
// use App\Models\PurchaseDetails;

class ProductService
{
    protected $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function mostViewProducts()
    {
        $products = $this->model->with(['rating'])
             ->where('status', 'Active')
            ->orderBy('total_view', 'desc')
            ->get()
            ->take(6);

        return $this->productMap($products);
    }

    public function randomProducts()
    {
        $products = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->inRandomOrder()
            ->get()
            ->take(12);

        return $this->productMap($products);
    }
    public function latestProduct()
    {
        $products = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('is_special', '!=', 1)
            ->orderBy('id','desc')
            ->get();

        return $this->productMap($products);
    }

    private function productMap($products)
    {
        $currentDateTime = strtotime(Carbon::now());

        $datas = $products->map(function ($data) use ($currentDateTime) {
            if ($data->has_discount)
                $data->hasDiscount = (strtotime($data->discount_start_at) <= $currentDateTime && strtotime($data->discount_end_at) < $currentDateTime);
            else
                $data->hasDiscount = false;

            return $data;
        });

        return $datas;
    }



    public function getProductDetails($slug)
    {
        return $this->model
        ->with([
            'rating',
            'descriptions',
            'features',
            'specifications',
            'includes',
            'accessories',
            'productImage' => function ($query) {
                $query->active();
            }
        ])
        ->where('status', 'Active')
        ->where('slug', $slug)
        ->firstOrFail();
    }

    public function getProductImages($productId)
        {
            return ProductImage::where('product_id', $productId)
                    ->where('status', 'Active')
                    ->whereNull('deleted_at')
                    ->get();
        }



    public function relatedProductsByProdyct($productInfo)
    {
        return $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('sub_category_id', $productInfo->sub_category_id)
            ->get()
            ->take(6);
    }

    public function productsByBrand($brandInfo)
    {
        return $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('brand_id', $brandInfo->id ?? null)
            ->paginate(9);
    }

    public function productsByCategory($categoryInfo)
    {
        $query = $this->model->with(['rating'])->where('status', 'Active');

        if ($categoryInfo->type == 'Main')
            $query->where('category_id', $categoryInfo->id);

        if ($categoryInfo->type == 'Sub')
            $query->where('sub_category_id', $categoryInfo->id);

        if ($categoryInfo->type == 'Child')
            $query->where('normal_category_id', $categoryInfo->id);

        $dataList = $query->paginate(9);

        return $dataList;
    }

    public function searchProduct($searchText)
    {
        $query = $this->model->with(['rating'])->where('status', 'Active');

        $query->where(function ($subQuery) use ($searchText) {
            $subQuery->where('name', 'like', '%' . $searchText . '%')
                ->orWhere('meta_title', 'like', '%' . $searchText . '%')
                ->orWhere('meta_key', 'like', '%' . $searchText . '%')
                ->orWhere('meta_description', 'like', '%' . $searchText . '%');
        });

        $dataList = $query->paginate(9);

        return $dataList;
    }
    public function popularProducts()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->orderBy('total_view', 'desc');

        $dataList = $query->paginate(9);

        return $dataList;
    }

    public function recentSoldItems()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->inRandomorder();

        $dataList = $query->paginate(9);

        return $dataList;
    }

    public function newProducts()
    {
        $query = $this->model->with(['rating', 'productAttributes'])
            ->where('status', 'Active')
            ->where('is_special', 1)
            ->inRandomOrder();

        $dataList = $query->get()->take(36);

        return $dataList;
    }
    public function offersProducts()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('has_discount', 1)
            ->inRandomOrder();

        $dataList = $query->paginate(9);

        return $dataList;
    }

    public function purchaseDetailService($id)
    {
        $query = $this->model->where('id', $id)->first();
        if(!$query) return null;

        return null; // PurchaseDetails model not found
        // return PurchaseDetails::where('stock_id', $query->stock_id ?? null)->first() ?? null;
    }
}
