<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('hospital_name');
            $table->string('license_number')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('contact_number', 20)->nullable();
            $table->string('emergency_number', 20)->nullable();
            $table->text('operating_hours')->nullable();
            $table->boolean('is_blood_bank')->default(false);
            $table->integer('reputation_score')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
