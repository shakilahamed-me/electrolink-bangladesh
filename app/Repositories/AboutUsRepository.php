<?php

namespace App\Repositories;

use App\Interfaces\AboutUsInterface;
use App\Models\AboutUs;

class AboutUsRepository implements AboutUsInterface
{
    protected $model;

    public function __construct(AboutUs $model)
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

    public function findOne()
    {
        return $this->model->whereNull('deleted_at')->where('status','Active')->first();
    }
    
    public function findByType($type)
    {
        return $this->model->whereNull('deleted_at')
                    ->where('status','Active')
                    ->where('type', $type)
                    ->first();
    }
    
    public function createOrUpdate(array $data)
    {
        $type = $data['type'] ?? 'Who We Are';
        
        $dataInfo = $this->model
                    ->whereNull('deleted_at')
                    ->where('status','Active')
                    ->where('type', $type)
                    ->first();

        if(!empty($dataInfo)){

             $dataInfo->update($data);

            return $dataInfo;
        }
        else{
           return $this->model->create($data);
        }

    }
}
