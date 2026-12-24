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
        Schema::create('partner_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')
                ->unique()
                ->constrained('profiles')
                ->cascadeOnDelete();

            $table->foreignId('religion_id')
                ->nullable()
                ->constrained('religions')
                ->nullOnDelete();

            $table->foreignId('caste_id')
                ->nullable()
                ->constrained('castes')
                ->nullOnDelete();

            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();

            $table->decimal('height_min', 5, 2)->nullable();
            $table->decimal('height_max', 5, 2)->nullable();

            $table->string('education_preference')->nullable();
            $table->string('location_preference')->nullable();

            $table->text('other_preference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_preferences');
    }
};
