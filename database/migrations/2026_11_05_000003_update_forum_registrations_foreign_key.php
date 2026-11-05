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
        Schema::table('forum_registrations', function (Blueprint $table) {
            $table->dropForeign(['forum_id']);
            $table->foreign('forum_id')->references('id')->on('dekut_collaboration_hubs')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forum_registrations', function (Blueprint $table) {
            $table->dropForeign(['forum_id']);
            $table->foreign('forum_id')->references('id')->on('engagement_forums')->cascadeOnDelete();
        });
    }
};