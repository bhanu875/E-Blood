<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('donor_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['registered', 'attended', 'no_show'])->default('registered');
            $table->timestamps();
            
            // A donor can only register for a campaign once
            $table->unique(['campaign_id', 'donor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_participants');
    }
};
