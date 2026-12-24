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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            // One profile belongs to one user
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('full_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 50)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->string('marital_status', 100)->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('caste', 100)->nullable();
            $table->string('mother_tongue', 100)->nullable();

            // Location details
            $table->string('country', 100)->nullable();
            $table->string('division', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('upazila_or_thana', 100)->nullable();
            $table->string('postal_code', 100)->nullable();
            $table->string('present_address')->nullable();
            $table->string('permanent_address')->nullable();

            // Professional details
            $table->string('occupation')->nullable();
            $table->string('company_name')->nullable();
            $table->decimal('annual_income', 12, 2)->nullable();

            // Contact details
            $table->string('guardian_number', 20)->nullable();
            $table->string('emergency_contact_number', 20)->nullable();

            $table->text('about_me')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
