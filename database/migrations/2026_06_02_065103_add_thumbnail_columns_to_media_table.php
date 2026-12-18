<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {

            $table->string('thumb_path')->nullable()->after('url');

            $table->string('thumb_url')->nullable()->after('thumb_path');

            $table->integer('thumb_width')->nullable()->after('height');

            $table->integer('thumb_height')->nullable()->after('thumb_width');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {

            $table->dropColumn([
                'thumb_path',
                'thumb_url',
                'thumb_width',
                'thumb_height',
            ]);
        });
    }
};