<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('featured_image_original_name', 255)
                ->nullable()
                ->after('featured_image');
        });

        Schema::table('article_images', function (Blueprint $table) {
            $table->string('original_name', 255)
                ->nullable()
                ->after('path');
        });
    }

    public function down(): void
    {
        Schema::table('article_images', function (Blueprint $table) {
            $table->dropColumn('original_name');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('featured_image_original_name');
        });
    }
};
