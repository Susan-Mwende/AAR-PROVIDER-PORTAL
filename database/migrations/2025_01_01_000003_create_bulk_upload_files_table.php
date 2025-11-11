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
        Schema::create('bulk_upload_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulk_upload_id')->constrained()->onDelete('cascade');

            // File information
            $table->string('filename');
            $table->string('file_path'); // Path within the archive
            $table->bigInteger('file_size')->nullable();
            $table->string('file_extension', 10)->nullable();
            $table->string('mime_type')->nullable();
            $table->timestamp('file_modified_at')->nullable();

            // Validation status
            $table->enum('validation_status', [
                'valid',
                'missing',
                'extra',
                'warning',
                'error'
            ])->default('valid');

            // Excel data mapping
            $table->boolean('found_in_excel')->default(false);
            $table->integer('excel_row_number')->nullable();
            $table->json('excel_data')->nullable(); // Store the corresponding Excel row data

            // File processing results
            $table->json('validation_issues')->nullable(); // Specific issues for this file
            $table->text('validation_notes')->nullable();

            // Claims data from Excel (for quick access)
            $table->string('patient_name')->nullable();
            $table->string('provider_name')->nullable();
            $table->decimal('claim_amount', 10, 2)->nullable();
            $table->string('claim_type')->nullable();
            $table->date('date_of_service')->nullable();

            // File checksum for integrity
            $table->string('file_checksum', 64)->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['bulk_upload_id', 'validation_status']);
            $table->index(['filename']);
            $table->index(['validation_status']);
            $table->index(['found_in_excel']);
            $table->index(['patient_name']);
            $table->index(['provider_name']);
            $table->index(['claim_amount']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_upload_files');
    }
};