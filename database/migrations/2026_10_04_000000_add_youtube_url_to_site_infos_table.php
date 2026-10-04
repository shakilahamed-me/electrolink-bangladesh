<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('site_infos', 'youtube_url')) {
            Schema::table('site_infos', function (Blueprint $table) {
                $table->string('youtube_url')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('site_infos', 'youtube_url')) {
            Schema::table('site_infos', function (Blueprint $table) {
                $table->dropColumn('youtube_url');
            });
        }
    }
};
