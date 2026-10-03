<?php

namespace App\Repositories;

use App\Interfaces\FaqInterface;
use App\Models\Faq;

class FaqRepository implements FaqInterface
{
    protected $model;

    public function __construct(Faq $model)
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

        if (!empty($dataInfo)) {

            $dataInfo->deleted_at = date('Y-m-d H:i:s');

            $dataInfo->status = 'Deleted';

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
        return $this->model->whereNull('deleted_at')->where('status', 'Active')->first();
    }
    public function createOrUpdate(array $data)
    {
        $dataInfo = $this->model
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->first();

        if (!empty($dataInfo)) {

            $dataInfo->update($data);

            return $dataInfo;
        } else {
            return $this->model->create($data);
        }
    }

    public function activeList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function faqActiveList()
    {
        return $this->model
            ->with(['category', 'subCategory'])
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
}
