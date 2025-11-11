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
        Schema::create('bulk_upload_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulk_upload_id')->constrained()->onDelete('cascade');

            // Validation status and summary
            $table->enum('validation_status', ['passed', 'failed', 'warning'])->default('failed');
            $table->text('validation_summary')->nullable();

            // Counts and statistics
            $table->integer('total_files_in_archive')->default(0);
            $table->integer('total_rows_in_excel')->default(0);
            $table->integer('critical_issues_count')->default(0);
            $table->integer('warning_issues_count')->default(0);
            $table->integer('missing_files_count')->default(0);
            $table->integer('extra_files_count')->default(0);
            $table->integer('data_mismatch_count')->default(0);

            // Detailed validation data
            $table->longText('inconsistencies_data')->nullable(); // JSON data
            $table->longText('archive_contents_data')->nullable(); // JSON data
            $table->longText('excel_data')->nullable(); // JSON data

            // Validation performance metrics
            $table->integer('validation_duration_seconds')->nullable();
            $table->bigInteger('memory_usage_mb')->nullable();

            // Timestamps
            $table->timestamp('validation_started_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['bulk_upload_id']);
            $table->index(['validation_status']);
            $table->index(['validated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_upload_validations');
    }
};