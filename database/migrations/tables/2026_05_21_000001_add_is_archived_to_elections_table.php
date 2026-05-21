<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This migration adds the is_archived status to elections to support
     * the Data Lifecycle Management requirement.
     */
    public function up(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });
    }
};
