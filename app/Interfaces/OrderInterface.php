<?php

namespace App\Interfaces;

interface OrderInterface
{
    public function list();
    public function all();
    public function find($id);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
    // public function changeStatus($request);
    public function orderListForCustomer();
    public function customerlastDeliveryAddress($customerId);
    public function invoice($id);
    public function invoiceForCustomer($order_id);
    public function orderStatusLogs($order_id);
}
