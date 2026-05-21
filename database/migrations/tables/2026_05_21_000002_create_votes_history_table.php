<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the votes_history table for long-term data archiving.
     * This fulfills the Data Warehousing pillar of the course.
     */
    public function up(): void
    {
        Schema::create('votes_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vote_id'); // Original ID
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('election_id');
            $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('position_id');
            $table->timestamp('voted_at');
            $table->timestamp('archived_at')->useCurrent();

            // We use standard indexes instead of Foreign Keys with Cascade 
            // to ensure the history remains even if users/candidates are deleted.
            $table->index('election_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes_history');
    }
};
