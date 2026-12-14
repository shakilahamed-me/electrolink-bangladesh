<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $parentId = \App\Models\Module::where('id', 22)
            ->orWhere('name', 'WebSite')
            ->value('id');

        \App\Models\Module::create([
            'name' => 'Our Business',
            'icon' => 'briefcase',
            'route' => 'admin.ourBusiness.index',
            'parent_id' => $parentId,
            'permission_name' => 'our-business',
            'sorting' => 2,
            'status' => 'Active',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \App\Models\Module::where('name', 'Our Business')->where('parent_id', 22)->delete();
    }
};
