<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('cta_first_title')->nullable()->after('seo_keywords');
            $table->string('cta_first_url')->nullable()->after('cta_first_title');
            $table->string('cta_last_title')->nullable()->after('cta_first_url');
            $table->string('cta_last_url')->nullable()->after('cta_last_title');
            $table->json('faqs')->nullable()->after('cta_last_url');
            if (!Schema::hasColumn('blogs', 'is_active')) {
                $table->boolean('is_active')->default(1)->after('faqs');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'cta_first_title',
                'cta_first_url',
                'cta_last_title',
                'cta_last_url',
                'faqs',
                'is_active',
            ]);
        });
    }
};
