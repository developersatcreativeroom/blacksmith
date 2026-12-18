<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->enum('type', ['blog', 'trade'])
                ->default('blog')
                ->after('faqs');

            $table->date('event_start_date')->nullable()->after('post_date');
            $table->date('event_end_date')->nullable()->after('event_start_date');

            $table->string('venue')->nullable()->after('event_end_date');
            $table->string('city')->nullable()->after('venue');
            $table->string('state')->nullable()->after('city');
            $table->string('country')->nullable()->after('state');
            $table->string('booth_no')->nullable()->after('country');

            $table->string('banner_image')->nullable()->after('image');
            $table->json('gallery')->nullable()->after('banner_image');

            $table->string('event_website')->nullable()->after('gallery');
            $table->string('brochure')->nullable()->after('event_website');

            $table->integer('sort_order')->default(0)->after('brochure');
            $table->boolean('featured')->default(false)->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'event_start_date',
                'event_end_date',
                'venue',
                'city',
                'state',
                'country',
                'booth_no',
                'banner_image',
                'gallery',
                'event_website',
                'brochure',
                'sort_order',
                'featured',
            ]);
        });
    }
};