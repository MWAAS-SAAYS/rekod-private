<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('engagement_forums', 'dekut_collaboration_hubs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('dekut_collaboration_hubs', 'engagement_forums');
    }
};