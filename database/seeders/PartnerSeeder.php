<?php

namespace database\seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    public function run()
    {
        // Add Partners Module to Admin Menu
        $module = Module::updateOrCreate(
            ['name' => 'Partners'],
            [
                'route' => 'admin.partner.index',
                'icon' => 'users',
                'status' => 'Active',
                'sorting' => 100, // Put it at the end
            ]
        );

        // Add Demo Partners
        $demoPartners = [
            ['name' => 'Partner 1', 'link' => 'https://example.com', 'sorting' => 1],
            ['name' => 'Partner 2', 'link' => 'https://example.com', 'sorting' => 2],
            ['name' => 'Partner 3', 'link' => 'https://example.com', 'sorting' => 3],
            ['name' => 'Partner 4', 'link' => 'https://example.com', 'sorting' => 4],
            ['name' => 'Partner 5', 'link' => 'https://example.com', 'sorting' => 5],
            ['name' => 'Partner 6', 'link' => 'https://example.com', 'sorting' => 6],
        ];

        foreach ($demoPartners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], $partner);
        }
    }
}
