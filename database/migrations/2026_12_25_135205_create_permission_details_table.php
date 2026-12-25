<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permission_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('permission_id')
                ->unique()
                ->constrained('permissions')
                ->cascadeOnDelete();

            $table->string('label', 150);
            $table->text('description')->nullable();
            $table->string('module', 100);

            $table->timestamps();

            $table->index('module');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_details');
    }
};
