<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('site_infos', 'footer_content')) {
            Schema::table('site_infos', function (Blueprint $table) {
                $table->text('footer_content')->nullable()->after('youtube_url');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('site_infos', 'footer_content')) {
            Schema::table('site_infos', function (Blueprint $table) {
                $table->dropColumn('footer_content');
            });
        }
    }
};
