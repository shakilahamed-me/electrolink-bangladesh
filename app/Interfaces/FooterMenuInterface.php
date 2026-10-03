<?php

namespace App\Interfaces;

interface FooterMenuInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function mainMenu();
    public function delete($id);
    public function changeStatus($request);
    public function getChildCategories($parentId);
    public function finyBySlug($slug);
    public function finyBySlugWithChilds($slug);
}
