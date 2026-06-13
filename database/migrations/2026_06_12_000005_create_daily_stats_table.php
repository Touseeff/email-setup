<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('domain');
            $table->string('sender_email');
            $table->integer('emails_sent')->default(0);
            $table->integer('bounces')->default(0);
            $table->timestamps();

            $table->unique(['date', 'sender_email']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stats');
    }
};
