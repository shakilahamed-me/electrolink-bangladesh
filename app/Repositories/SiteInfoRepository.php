<?php

namespace App\Repositories;

use App\Interfaces\SiteInfoInterface;
use App\Models\SiteInfo;

class SiteInfoRepository implements SiteInfoInterface
{
    protected $model;

    public function __construct(SiteInfo $model)
    {
        $this->model = $model;
    }

    public function find()
    {
        return $this->model
        ->whereNull('deleted_at')
        ->where('status','Active')
        ->first();
    }

    public function createOrUpdate(array $data)
    {
        $dataInfo = $this->model
                    ->whereNull('deleted_at')
                    ->where('status','Active')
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