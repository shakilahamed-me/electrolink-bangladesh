<?php

namespace App\Interfaces;

interface ProductStockInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function addStock(array $data);
    public function updateStock(array $data, $id);

    public function delete($id);
    public function changeStatus($request);
    public function activeList();
    public function variationInfoByProduct($productId,$sizeId,$colorId);
}