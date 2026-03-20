<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('listing_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('ad_type', ['featured_listing', 'banner', 'homepage_promoted', 'category_promoted']);
            $table->string('title');
            $table->string('image')->nullable();
            $table->string('target_url');
            $table->json('location_targeting')->nullable(); // {cities, states, countries}
            $table->integer('impressions_count')->default(0);
            $table->integer('clicks_count')->default(0);
            $table->enum('status', ['pending', 'active', 'paused', 'rejected', 'expired'])->default('pending');
            $table->timestamp('starts_at');
            $table->timestamp('expires_at');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->index('status');
            $table->index('ad_type');
            $table->index(['starts_at', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
