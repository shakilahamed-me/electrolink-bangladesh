<?php

namespace App\Interfaces;

interface GalleryInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
    public function changeStatus($request);
    public function activeList();
    public function findBySlug($slug);
    public function galleryList($limit);
}
