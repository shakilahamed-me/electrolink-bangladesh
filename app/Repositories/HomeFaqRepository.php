<?php

namespace App\Repositories;

use App\Interfaces\HomeFaqInterface;
use App\Models\HomeFaq;

class HomeFaqRepository implements HomeFaqInterface
{
    protected $model;

    public function __construct(HomeFaq $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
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
        if (!empty($dataInfo)) {
            $dataInfo->delete(); // Soft delete handled by model trait
            return true;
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
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
}
