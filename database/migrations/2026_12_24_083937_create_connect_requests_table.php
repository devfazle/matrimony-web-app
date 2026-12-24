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
        Schema::create('connect_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_profile_id')
                ->constrained('profiles')
                ->cascadeOnDelete();

            $table->foreignId('receiver_profile_id')
                ->constrained('profiles')
                ->cascadeOnDelete();

            $table->string('status', 50)->default('pending');
            $table->date('sent_date')->useCurrent();

            $table->timestamps();

            // Prevent duplicate requests from the same sender
            $table->unique(
                ['sender_profile_id', 'receiver_profile_id'],
                'unique_connect_request'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connect_requests');
    }
};
