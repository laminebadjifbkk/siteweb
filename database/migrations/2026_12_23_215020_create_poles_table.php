<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poles', function (Blueprint $table) {
            $table->id();

            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('city', 100);

            $table->json('regions');

            $table->string('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('manager', 120)->nullable();

            $table->string('color', 7)->default('#00853F');

            $table->decimal('map_x', 8, 2)->nullable();
            $table->decimal('map_y', 8, 2)->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poles');
    }
};
