<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->unsignedBigInteger('related_id')->nullable();
            $table->string('related_type')->nullable();

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('alt_text')->nullable();

            $table->string('file_name');
            $table->string('original_name')->nullable();

            $table->string('path');
            $table->string('url')->nullable();

            $table->string('mime_type')->nullable();
            $table->string('extension', 20)->nullable();

            $table->unsignedBigInteger('size')->nullable();

            $table->enum('media_type', [
                'image',
                'video',
                'audio',
                'document',
                'other'
            ])->default('image');

            $table->integer('width')->nullable();
            $table->integer('height')->nullable();

            $table->integer('sort_order')->default(0);

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index(['related_id', 'related_type']);
            $table->index('media_type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};