<?php
declare(strict_types=1);
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_searches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('field_taxonomy_id')->nullable()->constrained('field_taxonomy')->nullOnDelete();
            $table->foreignId('county_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('town_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['user_id','field_taxonomy_id','county_id','town_id'], 'saved_search_unique');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('saved_searches');
    }
};
