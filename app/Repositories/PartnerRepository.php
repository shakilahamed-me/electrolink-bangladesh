<?php

namespace App\Repositories;

use App\Interfaces\PartnerInterface;
use App\Models\Partner;

class PartnerRepository implements PartnerInterface
{
    protected $model;

    public function __construct(Partner $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->query();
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
            return $dataInfo->delete();
        }
        return false;
    }

    public function changeStatus($request)
    {
        $dataInfo = $this->model->findOrFail($request->id);
        $dataInfo->update(['status' => $request->status]);
        return $dataInfo;
    }

    public function activeList()
    {
        return $this->model
                    ->where('status','Active')
                    ->orderBy('sorting','asc')
                    ->get();
    }
}
