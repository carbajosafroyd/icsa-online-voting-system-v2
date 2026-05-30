<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Safety Net: Adds a composite unique index to the votes table.
     * This is the "last line of defense" — even if the application logic
     * has a bug, the database engine itself will reject a duplicate vote.
     */
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            // Prevent duplicate votes: same user cannot vote for the same
            // candidate in the same position within the same election
            $table->unique(
                ['user_id', 'election_id', 'position_id', 'candidate_id'],
                'unique_vote_per_user_position'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('votes', function (Blueprint $table) {
            $table->dropUnique('unique_vote_per_user_position');
        });
        Schema::enableForeignKeyConstraints();
    }
};
