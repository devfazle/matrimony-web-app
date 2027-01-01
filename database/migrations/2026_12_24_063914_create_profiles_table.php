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

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('gender_id')
                ->nullable()
                ->constrained('genders')
                ->nullOnDelete();

            $table->foreignId('religion_id')
                ->nullable()
                ->constrained('religions')
                ->nullOnDelete();

            $table->foreignId('sect_id')
                ->nullable()
                ->constrained('sects')
                ->nullOnDelete();

            $table->foreignId('mother_tongue_id')
                ->nullable()
                ->constrained('mother_tongues')
                ->nullOnDelete();

            $table->foreignId('marital_status_id')
                ->nullable()
                ->constrained('marital_statuses')
                ->nullOnDelete();

            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            $table->foreignId('division_id')
                ->nullable()
                ->constrained('divisions')
                ->nullOnDelete();

            $table->foreignId('district_id')
                ->nullable()
                ->constrained('districts')
                ->nullOnDelete();

            $table->string('full_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->string('occupation')->nullable();
            $table->string('company_name')->nullable();
            $table->decimal('annual_income', 12, 2)->nullable();
            $table->string('guardian_number', 20)->nullable();
            $table->string('emergency_contact_number', 20)->nullable();
            $table->string('upazila_or_thana', 100)->nullable();
            $table->string('postal_code', 100)->nullable();
            $table->string('present_address')->nullable();
            $table->string('permanent_address')->nullable();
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
