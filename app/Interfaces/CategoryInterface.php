<?php

namespace App\Interfaces;

interface CategoryInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function mainCategory();
    public function delete($id);
    public function changeStatus($request);
    public function getChildCategories($parentId);
    public function findBySlug($slug);
    public function findBySlugWithChilds($slug);
    public function allActiveList();

}
