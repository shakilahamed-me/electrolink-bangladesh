<?php

namespace App\Interfaces;

interface AboutUsInterface
{
    public function list();
    public function all();
    public function find($id);
    public function findOne();
    public function findByType($type);
    public function createOrUpdate(array $data);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
    public function changeStatus($request);
}
