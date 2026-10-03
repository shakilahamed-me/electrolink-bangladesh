<?php

namespace App\Interfaces;

interface HomeFaqInterface
{
    public function list();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
    public function activeList();
    public function changeStatus($request);
}
