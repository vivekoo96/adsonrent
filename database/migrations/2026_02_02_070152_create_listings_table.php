<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('business_profile_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['service', 'product'])->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('restrict');
            $table->text('description');
            $table->json('images')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('price_type', ['fixed', 'negotiable', 'contact'])->nullable();
            $table->string('location_city')->nullable();
            $table->string('location_state')->nullable();
            $table->string('location_country')->nullable();
            $table->json('tags')->nullable();
            $table->json('contact_methods')->nullable(); // {call, email, whatsapp, website}
            $table->integer('views_count')->default(0);
            $table->enum('status', ['draft', 'pending', 'active', 'expired', 'suspended'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('slug');
            $table->index('status');
            $table->index('type');
            $table->index('is_featured');
            $table->index(['location_city', 'location_state', 'location_country']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
