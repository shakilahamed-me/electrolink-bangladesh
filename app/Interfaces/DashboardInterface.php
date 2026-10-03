<?php

namespace App\Interfaces;

interface DashboardInterface
{

    public function activeCustomers();
    public function inactiveCustomers();
    public function products();
}
