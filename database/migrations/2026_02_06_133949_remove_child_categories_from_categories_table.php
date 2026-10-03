<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Delete all child categories (type = 'Child') from categories table
        // for Product, Industry, and Solution modules
        DB::table('categories')
            ->where('type', 'Child')
            ->whereIn('module', ['Product', 'Industry', 'Solution'])
            ->delete();
            
        echo "Child categories removed from categories table.\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot reverse this migration as we've deleted data
        echo "Cannot reverse child category deletion.\n";
    }
};
