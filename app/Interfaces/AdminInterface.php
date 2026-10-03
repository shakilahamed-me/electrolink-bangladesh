<?php

namespace App\Interfaces;

interface AdminInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function adminExists($email);
    public function delete($id);
    public function changeStatus($request);
}