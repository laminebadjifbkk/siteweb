<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Informations sur l'expéditeur
            $table->string('name', 150);
            $table->string('email', 255);
            $table->string('phone', 50)->nullable();

            // Contenu de la demande
            $table->string('subject', 50);
            $table->text('message');

            // Suivi administratif
            $table->string('status', 20)->default('nouveau');
            $table->boolean('consent')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
