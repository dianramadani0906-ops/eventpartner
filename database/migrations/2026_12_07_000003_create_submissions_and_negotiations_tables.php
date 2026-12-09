<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsorship_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('sponsorship_packages')->restrictOnDelete();
            $table->foreignId('sponsor_id')->constrained('users')->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('pic_name');
            $table->string('pic_title')->nullable();
            $table->string('pic_email');
            $table->string('pic_phone', 30);
            $table->decimal('proposed_amount', 15, 2)->nullable();
            $table->text('cooperation_goals')->nullable();
            $table->text('special_requests')->nullable();
            $table->enum('status', [
                'submitted',
                'under_review',
                'negotiating',
                'accepted',
                'rejected',
                'cancelled',
            ])->default('submitted')->index();
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['event_id', 'status']);
            $table->index(['sponsor_id', 'status']);
        });

        Schema::create('submission_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('sponsorship_submissions')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('document_type')->default('proposal'); // proposal, company_profile, supporting
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        Schema::create('negotiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->unique()->constrained('sponsorship_submissions')->cascadeOnDelete();
            $table->enum('status', ['open', 'deal_reached', 'closed', 'cancelled'])->default('open')->index();
            $table->decimal('current_offer_amount', 15, 2)->nullable();
            $table->text('agreed_terms_summary')->nullable();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('negotiation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('negotiation_id')->constrained('negotiations')->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('message_type', ['text', 'offer', 'system'])->default('text');
            $table->text('body');
            $table->decimal('offer_amount', 15, 2)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->unsignedBigInteger('attachment_size')->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();

            $table->index(['negotiation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negotiation_messages');
        Schema::dropIfExists('negotiations');
        Schema::dropIfExists('submission_documents');
        Schema::dropIfExists('sponsorship_submissions');
    }
};
