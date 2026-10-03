<?php

namespace App\Repositories;

use App\Interfaces\FooterMenuInterface;
use App\Models\FooterMenu;

class FooterMenuRepository implements FooterMenuInterface
{
    protected $model;

    public function __construct(FooterMenu $model)
    {
        $this->model = $model;
    }

    public function mainMenu()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('sorting', 'asc')
            ->get();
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

    public function mainActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function subActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function normalActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Normal')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function getChildCategories($parentId)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('parent_id', $parentId)
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function finyBySlug($slug)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();
    }
    public function finyBySlugWithChilds($slug)
    {
        return $this->model
            ->with(['childs' => function ($q) {
                $q->whereNull('deleted_at')
                    ->where('status', 'Active');
            }, 'parent' => function ($q) {
                $q->whereNull('deleted_at')
                    ->where('status', 'Active');
            }])
            ->whereNull('deleted_at')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();
    }
}
