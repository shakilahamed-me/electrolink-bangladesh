<?php

namespace App\Interfaces;

interface SiteInfoInterface
{
    public function find();
    public function createOrUpdate(array $data);
}