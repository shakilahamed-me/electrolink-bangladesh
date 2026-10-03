<?php

namespace App\Repositories;

use App\Interfaces\ProductAttributesInterface;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductAttribute;
use App\Models\Unit;

class ProductAttributesRepository implements ProductAttributesInterface
{
    protected $model;

    public function __construct(ProductAttribute $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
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

        $dataInfo->update($request->all());

        return $dataInfo;
    }



    public function brands()
    {
        return Brand::select('id', 'name')->where('status', 'active')->get();
    }

    public function categories()
    {
        return Category::select('id', 'name')->where('status', 'active')->get();
    }

    public function units()
    {
        return Unit::select('id')->get();
    }

    public function activeList()
    {
        return $this->model
                    ->whereNull('deleted_at')
                    ->where('status','Active')
                    ->get();
    }
    public function findBySlug($slug)
    {
        return $this->model
                    ->whereNull('deleted_at')
                    ->where('status','Active')
                    ->where('slug',$slug)
                    ->firstOrFail();
    }

}
