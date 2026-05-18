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
        Schema::create('vote_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('election_id');
            $table->string('election_title');
            $table->unsignedBigInteger('user_id');
            $table->string('student_id');
            $table->string('user_name');
            $table->string('user_email');
            $table->string('course');
            $table->string('year_level');
            $table->string('section');
            $table->string('action'); // e.g., 'VOTED'
            $table->timestamp('created_at')->useCurrent();
            
            // Optional: Keep a reference to the first vote ID of the ballot
            $table->unsignedBigInteger('vote_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_audit_logs');
    }
};
