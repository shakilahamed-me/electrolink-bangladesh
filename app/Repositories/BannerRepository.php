<?php

namespace App\Repositories;

use App\Interfaces\BannerInterface;
use App\Models\Banner;

class BannerRepository implements BannerInterface
{
    protected $model;

    public function __construct(Banner $model)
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

    public function activeList()
    {
        return $this->model
            ->where('status', 'Active')
            ->orderBy('id', 'desc')
            ->get();
    }

    public static function normalizeTargetUrl(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        $path = parse_url($value, PHP_URL_PATH);
        $normalized = trim((string) ($path !== false && $path !== null ? $path : $value), '/');

        return strtolower($normalized);
    }

    public function findByTarget(string $slug): ?Banner
    {
        $normalizedSlug = self::normalizeTargetUrl($slug);

        return $this->activeList()->first(function ($banner) use ($normalizedSlug) {
            return self::normalizeTargetUrl($banner->target_url) === $normalizedSlug;
        });
    }
}
