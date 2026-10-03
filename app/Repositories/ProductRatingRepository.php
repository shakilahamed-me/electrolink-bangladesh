<?php

namespace App\Repositories;

use App\Interfaces\ProductRatingInterface;
use App\Models\ProductRating;

class ProductRatingRepository implements ProductRatingInterface
{
    protected $model;

    public function __construct(ProductRating $model)
    {
        $this->model = $model;
    }

    // public function list()
    // {
    //     return $this->model->whereNull('deleted_at');
    // }

    public function list()
        {
            return $this->model
                ->whereNull('product_ratings.deleted_at')
                ->leftJoin('products', 'products.id', '=', 'product_ratings.product_id')
                ->leftJoin('customers', 'customers.id', '=', 'product_ratings.customer_id')
                ->select(
                    'product_ratings.*',
                    'products.name as product_name',
                    'customers.name as customer_name'
                );
        }


    public function all()
    {
        return $this->model->whereNull('deleted_at')->all();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(array $data, $id)
    {
        $dataInfo = $this->model->findOrFail($id);

        $dataInfo->update($data);

        return $dataInfo;
    }

    public function delete($id)
    {
        $dataInfo = $this->model->find($id);

        if(!empty($dataInfo)){

            $dataInfo->deleted_at=date('Y-m-d H:i:s');

            $dataInfo->status='Deleted';

            return ($dataInfo->save());
        }
            return false;
    }

    public function changeStatus($request)
    {
        $dataInfo = $this->model->findOrFail($request->id);

        if ($dataInfo->status == 'Inactive') {
            $dataInfo->status = 'Active';
        } else {
            $dataInfo->status = $request->status;
        }

        $dataInfo->save();

        return $dataInfo;
    }

}
