<?php

namespace App\Interfaces;

interface FaqInterface
{
    public function list();
    public function all();
    public function find($id);
    public function findOne();
    public function createOrUpdate(array $data);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
    public function changeStatus($request);
}
