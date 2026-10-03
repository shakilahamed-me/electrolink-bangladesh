<?php

namespace App\Repositories;

use App\Interfaces\AdminInterface;
use App\Models\Admin;

class AdminRepository implements AdminInterface
{
    protected $model;

    public function __construct(Admin $model)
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
    
    public function adminExists($userName)
    {
        return $this->model->whereNull('deleted_at')
                    ->where(function($q) use($userName){
                        $q->where('email',strtolower($userName))
                        ->orWhere('phone',$userName);
                    })->first();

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
}