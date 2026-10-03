<?php

namespace App\Interfaces;

interface HomeAboutInterface
{
    public function findFirst();
    public function createOrUpdate(array $data);
    public function saveImages($contentId, array $images);
    public function deleteImage($imageId);
}
