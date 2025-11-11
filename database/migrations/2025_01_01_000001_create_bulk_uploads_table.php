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
        Schema::create('bulk_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->uuid('upload_batch_id')->unique();

            // File information
            $table->string('archive_filename');
            $table->string('excel_filename');
            $table->string('archive_path')->nullable();
            $table->string('excel_path')->nullable();
            $table->bigInteger('archive_size')->nullable();
            $table->bigInteger('excel_size')->nullable();

            // Processing status
            $table->enum('status', [
                'uploaded',
                'processing',
                'validated',
                'has_inconsistencies',
                'validation_failed',
                'failed'
            ])->default('uploaded');

            // Counts and statistics
            $table->integer('total_files_in_archive')->nullable();
            $table->integer('total_rows_in_excel')->nullable();
            $table->integer('matched_files_count')->default(0);
            $table->integer('missing_files_count')->default(0);
            $table->integer('extra_files_count')->default(0);

            // Processing metadata
            $table->text('error_message')->nullable();
            $table->json('processing_metadata')->nullable();

            // Timestamps
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamp('validation_started_at')->nullable();
            $table->timestamp('validation_completed_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['upload_batch_id']);
            $table->index(['status']);
            $table->index(['uploaded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_uploads');
    }
};