<?php

namespace App\Repositories;

use App\Interfaces\CategoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryInterface
{
    protected $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
    }

    public function all()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->orderBy('sorting', 'asc')
            ->get();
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

    public function mainCategory($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->whereNull('parent_id')
            ->orderBy('sorting', 'asc')
            ->get();
    }


    public function mainActiveList($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function mainCategories($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function subActiveList($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function subCategories($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function childActiveList($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Child')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function childCategories($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
            ->where('type', 'Child')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function allActiveList($module = 'Product')
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('module', $module)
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

    // In CategoryRepository
    public function getChildCategoriesByParentId($parentId)
    {
        return $this->model
            ->where('type', 'Child')
            ->where('status', 'Active')
            ->where('parent_id', $parentId)
            ->whereNull('deleted_at')
            ->orderBy('sorting', 'asc')
            ->get();
    }


    public function findBySlug($slug)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();
    }

    public function findBySlugWithChilds($slug)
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


    public function getSubCategoriesByParentId($parentId)
    {
        return $this->model
            ->where('parent_id', $parentId)
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function categoriesWithFaqs()
    {
        return $this->model
            ->whereHas('faqs', function ($q) {
                $q->where('status', 'Active');
            })
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('id')
            ->get();
    }
}
