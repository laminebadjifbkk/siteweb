<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('newsletter_recipients', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campaign_id')
                ->constrained('newsletter_campaigns')
                ->cascadeOnDelete();

            $table->foreignId('subscriber_id')
                ->constrained('newsletter_subscribers')
                ->restrictOnDelete();

            // Copie de l'adresse au moment de la préparation de la campagne.
            $table->string('email', 254);

            $table->string('status', 30)
                ->default('pending')
                ->index();

            $table->unsignedSmallInteger('attempts')->default(0);

            $table->timestamp('sent_at')->nullable();
            $table->text('error')->nullable();

            $table->timestamps();

            $table->unique(
                ['campaign_id', 'subscriber_id'],
                'newsletter_campaign_subscriber_unique'
            );

            $table->index(['campaign_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_recipients');
    }
};
