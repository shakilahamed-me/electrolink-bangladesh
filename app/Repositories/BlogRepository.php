<?php

namespace App\Repositories;

use App\Interfaces\BlogInterface;
use App\Models\Blog;

class BlogRepository implements BlogInterface
{
    protected $model;

    public function __construct(Blog $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
    }
    public function contentlist()
    {
        return $this->model->whereNull('deleted_at')->where('type', 'Content');
    }

    public function all()
    {
        return $this->model->whereNull('deleted_at')->all();
    }

    public function find($id)
    {
        return $this->model->with('contents')->find($id);
    }

    public function findBySlug($slug)
    {
        return $this->model->with('contents')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->firstOrFail();
    }

    public function blogList()
    {
        return $this->model
            ->whereIn('type', ['Blog', 'Projects']) // শুধু Blog এবং Projects টানবে
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function filterBlogList($segment = null, $year = null)
    {
        return $this->model
            ->whereIn('type', ['Blog', 'Projects'])
            ->when($segment, function ($q) use ($segment) {
                $q->where('segment', $segment);
            })
            ->when($year, function ($q) use ($year) {
                $q->whereYear('created_at', $year);
            })
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function allSegments()
    {
        return $this->model
            ->whereIn('type', ['Blog', 'Projects'])
            ->where('status', 'Active')
            ->select('segment')
            ->distinct()
            ->get();
    }


    // public function contentList()
    // {
    //     return $this->model
    //         ->where('type', 'Content')
    //         ->where('status', 'Active')
    //         ->orderBy('created_at', 'desc')
    //         ->get();
    // }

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

    public function activeList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->get();
    }
}
