<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->string('agreement_number')->unique();
            $table->foreignId('submission_id')->unique()->constrained('sponsorship_submissions')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('sponsorship_packages')->restrictOnDelete();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sponsor_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('agreed_amount', 15, 2);
            $table->date('agreement_date');
            $table->json('deliverables')->nullable();
            $table->text('payment_terms');
            $table->text('cancellation_terms')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('status', [
                'draft',
                'sent_to_sponsor',
                'revision_requested',
                'signed',
                'active',
                'completed',
                'cancelled',
            ])->default('draft')->index();
            $table->string('organizer_signatory_name')->nullable();
            $table->string('organizer_signatory_title')->nullable();
            $table->longText('organizer_signature_data')->nullable();
            $table->timestamp('organizer_signed_at')->nullable();
            $table->string('sponsor_signatory_name')->nullable();
            $table->string('sponsor_signatory_title')->nullable();
            $table->longText('sponsor_signature_data')->nullable();
            $table->timestamp('sponsor_signed_at')->nullable();
            $table->text('revision_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organizer_id', 'status']);
            $table->index(['sponsor_id', 'status']);
        });

        Schema::create('agreement_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained('agreements')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        Schema::create('sponsorship_realizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained('agreements')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->enum('status', ['pending', 'in_progress', 'submitted_for_verification', 'completed'])->default('pending')->index();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('realization_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('realization_id')->constrained('sponsorship_realizations')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realization_documents');
        Schema::dropIfExists('sponsorship_realizations');
        Schema::dropIfExists('agreement_documents');
        Schema::dropIfExists('agreements');
    }
};
