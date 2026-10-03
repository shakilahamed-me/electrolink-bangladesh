<?php

namespace App\Repositories;

use App\Interfaces\IndustryInterface;
use App\Models\Industry;

class IndustryRepository implements IndustryInterface
{
    protected $model;

    public function __construct(Industry $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
    }

    public function all()
    {
        return $this->model->whereNull('deleted_at')->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }
    
    public function findBySlug($slug)
    {
        return $this->model
        ->where('slug',$slug)
        ->where('status','Active')
        ->whereNull('deleted_at')
        ->firstOrFail();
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
            return $dataInfo->delete();
        }
        return false;
    }

    public function changeStatus($request)
    {
        $dataInfo = $this->model->findOrFail($request->id);

        $dataInfo->update($request->all());

        return $dataInfo;
    }

    public function activeList()
    {
        return $this->model
                    ->whereNull('deleted_at')
                    ->where('status','Active')
                    ->get();
    }
}
