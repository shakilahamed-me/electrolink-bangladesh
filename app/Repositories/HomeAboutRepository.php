<?php

namespace App\Repositories;

use App\Interfaces\HomeAboutInterface;
use App\Models\HomeAboutContent;
use App\Models\HomeAboutImage;

class HomeAboutRepository implements HomeAboutInterface
{
    protected $model;
    protected $imageModel;

    public function __construct(HomeAboutContent $model, HomeAboutImage $imageModel)
    {
        $this->model = $model;
        $this->imageModel = $imageModel;
    }

    public function findFirst()
    {
        return $this->model->with('images')->first();
    }

    public function createOrUpdate(array $data)
    {
        $dataInfo = $this->model->first();

        if ($dataInfo) {
            $dataInfo->update($data);
            return $dataInfo;
        } else {
            return $this->model->create($data);
        }
    }

    public function saveImages($contentId, array $images)
    {
        foreach ($images as $imagePath) {
            $this->imageModel->create([
                'home_about_content_id' => $contentId,
                'image' => $imagePath,
            ]);
        }
    }

    public function deleteImage($imageId)
    {
        $image = $this->imageModel->find($imageId);
        if ($image) {
            return $image->delete();
        }
        return false;
    }
}
