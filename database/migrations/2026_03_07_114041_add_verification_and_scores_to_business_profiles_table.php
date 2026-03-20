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
        Schema::table('business_profiles', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('status');
            $table->integer('completeness_score')->default(0)->after('is_verified');
            $table->integer('ai_visibility_score')->default(0)->after('completeness_score');
            $table->json('services')->nullable()->after('ai_visibility_score');
            $table->json('gallery')->nullable()->after('services');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_profiles', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'completeness_score', 'ai_visibility_score', 'services', 'gallery']);
        });
    }
};
