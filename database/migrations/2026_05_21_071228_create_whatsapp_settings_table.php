<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('whatsapp_settings', function (Blueprint $table) {
            $table->id();
            $table->string('api_provider')->nullable();
            $table->string('connected_number')->nullable();
            $table->string('business_name')->nullable();
            $table->date('connected_since')->nullable();
            $table->string('last_message_sent')->nullable();
            $table->integer('messages_sent_month')->default(0);
            $table->boolean('is_connected')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_settings');
    }
};
