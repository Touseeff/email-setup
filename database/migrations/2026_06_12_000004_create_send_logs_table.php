<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('send_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->integer('step')->default(0);
            $table->string('domain');
            $table->string('sender_email');
            $table->string('postal_message_id')->nullable();
            $table->string('status')->default('sent'); // sent, bounced, failed
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();

            $table->index(['contact_id', 'campaign_id']);
            $table->index('sent_at');
            $table->index('domain');
            $table->index('sender_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('send_logs');
    }
};
