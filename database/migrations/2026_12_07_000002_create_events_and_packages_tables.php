<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('color', 30)->default('primary');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('event_categories')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('description');
            $table->date('start_date')->index();
            $table->date('end_date')->nullable();
            $table->string('time_range')->nullable();
            $table->string('location');
            $table->string('city')->index();
            $table->unsignedInteger('expected_audience')->default(0);
            $table->json('audience_stats')->nullable();
            $table->json('objectives')->nullable();
            $table->json('schedule')->nullable();
            $table->string('poster')->nullable();
            $table->string('proposal_deck')->nullable();
            $table->enum('status', ['draft', 'pending_review', 'published', 'closed', 'completed'])->default('draft')->index();
            $table->boolean('sponsorship_open')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sponsorship_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name'); // e.g., Platinum, Gold, Silver
            $table->string('badge_label')->nullable(); // e.g., Eksklusif Utama
            $table->string('tier_color', 30)->default('primary');
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->json('benefits');
            $table->unsignedInteger('quota')->default(1);
            $table->unsignedInteger('slots_filled')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsorship_packages');
        Schema::dropIfExists('events');
        Schema::dropIfExists('event_categories');
    }
};
