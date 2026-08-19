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
        Schema::create('messenger_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('messenger_conversation_id')->constrained('messenger_conversations')->onDelete('cascade');
            $table->string('facebook_message_id')->unique();
            $table->enum('sender_type', ['user', 'bot', 'admin'])->default('user');
            $table->string('sender_id')->nullable(); // Facebook user ID or admin ID
            $table->longText('message');
            $table->json('attachments')->nullable();
            $table->enum('status', ['sent', 'delivered', 'read'])->default('sent');
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
            
            $table->index(['messenger_conversation_id', 'created_at']);
            $table->index('facebook_message_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messenger_messages');
    }
};
