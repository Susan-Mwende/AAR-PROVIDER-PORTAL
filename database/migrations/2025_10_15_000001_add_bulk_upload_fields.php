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
        // Add additional fields to claims table for bulk upload support
        Schema::table('claims', function (Blueprint $table) {
            // Add missing fields that our bulk upload jobs expect
            $table->string('patient_name')->nullable()->after('claimraisedby');
            $table->string('patient_id')->nullable()->after('patient_name');
            $table->string('provider_name')->nullable()->after('patient_id');
            $table->string('encounter_number')->nullable()->after('provider_name');
            $table->string('diagnosis_code')->nullable()->after('encounter_number');
            $table->string('procedure_code')->nullable()->after('diagnosis_code');
            $table->text('treatment_notes')->nullable()->after('procedure_code');
            $table->date('claims_from')->nullable()->after('treatment_notes');
            $table->date('claims_to')->nullable()->after('claims_from');
            $table->string('category')->nullable()->after('claims_to');
            $table->text('description')->nullable()->after('category');

            // Add indexes for performance
            $table->index(['user_id', 'status'], 'claims_user_status_idx');
            $table->index(['batchno'], 'claims_batch_idx');
            $table->index(['invoice_date'], 'claims_invoice_date_idx');
            $table->index(['created_at'], 'claims_created_at_idx');
        });

        // Create bulk_upload_validations table if it doesn't exist
        if (!Schema::hasTable('bulk_upload_validations')) {
            Schema::create('bulk_upload_validations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bulk_upload_id')->constrained('bulk_uploads')->onDelete('cascade');
                $table->string('status')->default('pending');
                $table->integer('total_rows_processed')->default(0);
                $table->integer('valid_rows')->default(0);
                $table->integer('invalid_rows')->default(0);
                $table->integer('files_found')->default(0);
                $table->integer('files_missing')->default(0);
                $table->string('validation_summary')->nullable();
                $table->json('validation_details')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                // Indexes
                $table->index(['bulk_upload_id', 'status'], 'bulk_validation_upload_status_idx');
                $table->index(['status'], 'bulk_validation_status_idx');
                $table->index(['completed_at'], 'bulk_validation_completed_idx');
            });
        }

        // Update bulk_upload_files table with additional fields if needed
        if (Schema::hasTable('bulk_upload_files')) {
            Schema::table('bulk_upload_files', function (Blueprint $table) {
                if (!Schema::hasColumn('bulk_upload_files', 'validation_status')) {
                    $table->string('validation_status')->default('pending')->after('content_preview');
                }
                if (!Schema::hasColumn('bulk_upload_files', 'found_in_excel')) {
                    $table->boolean('found_in_excel')->default(false)->after('validation_status');
                }
                if (!Schema::hasColumn('bulk_upload_files', 'excel_row_number')) {
                    $table->integer('excel_row_number')->nullable()->after('found_in_excel');
                }
                if (!Schema::hasColumn('bulk_upload_files', 'file_type')) {
                    $table->string('file_type')->nullable()->after('excel_row_number');
                }
                if (!Schema::hasColumn('bulk_upload_files', 'crc_checksum')) {
                    $table->string('crc_checksum')->nullable()->after('file_type');
                }

                // Add indexes for performance
                $table->index(['bulk_upload_id', 'validation_status'], 'bulk_files_upload_validation_idx');
                $table->index(['found_in_excel'], 'bulk_files_found_excel_idx');
                $table->index(['filename'], 'bulk_files_filename_idx');
            });
        }

        // Add performance indexes to bulk_uploads table
        Schema::table('bulk_uploads', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'bulk_uploads_user_status_idx');
            $table->index(['status'], 'bulk_uploads_status_idx');
            $table->index(['uploaded_at'], 'bulk_uploads_uploaded_idx');
            $table->index(['validation_completed_at'], 'bulk_uploads_validation_completed_idx');
            $table->index(['created_at'], 'bulk_uploads_created_idx');
        });

        // Add indexes to users table for bulk upload performance
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasIndex('users', ['email'])) {
                $table->index(['email'], 'users_email_idx');
            }
            if (!Schema::hasIndex('users', ['status'])) {
                $table->index(['status'], 'users_status_idx');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_email_idx');
            $table->dropIndex('users_status_idx');
        });

        // Remove indexes from bulk_uploads table
        Schema::table('bulk_uploads', function (Blueprint $table) {
            $table->dropIndex('bulk_uploads_user_status_idx');
            $table->dropIndex('bulk_uploads_status_idx');
            $table->dropIndex('bulk_uploads_uploaded_idx');
            $table->dropIndex('bulk_uploads_validation_completed_idx');
            $table->dropIndex('bulk_uploads_created_idx');
        });

        // Remove fields and indexes from bulk_upload_files table
        if (Schema::hasTable('bulk_upload_files')) {
            Schema::table('bulk_upload_files', function (Blueprint $table) {
                $table->dropIndex('bulk_files_upload_validation_idx');
                $table->dropIndex('bulk_files_found_excel_idx');
                $table->dropIndex('bulk_files_filename_idx');

                if (Schema::hasColumn('bulk_upload_files', 'validation_status')) {
                    $table->dropColumn('validation_status');
                }
                if (Schema::hasColumn('bulk_upload_files', 'found_in_excel')) {
                    $table->dropColumn('found_in_excel');
                }
                if (Schema::hasColumn('bulk_upload_files', 'excel_row_number')) {
                    $table->dropColumn('excel_row_number');
                }
                if (Schema::hasColumn('bulk_upload_files', 'file_type')) {
                    $table->dropColumn('file_type');
                }
                if (Schema::hasColumn('bulk_upload_files', 'crc_checksum')) {
                    $table->dropColumn('crc_checksum');
                }
            });
        }

        // Drop bulk_upload_validations table
        Schema::dropIfExists('bulk_upload_validations');

        // Remove fields and indexes from claims table
        Schema::table('claims', function (Blueprint $table) {
            $table->dropIndex('claims_user_status_idx');
            $table->dropIndex('claims_batch_idx');
            $table->dropIndex('claims_invoice_date_idx');
            $table->dropIndex('claims_created_idx');

            $table->dropColumn([
                'patient_name',
                'patient_id',
                'provider_name',
                'encounter_number',
                'diagnosis_code',
                'procedure_code',
                'treatment_notes',
                'claims_from',
                'claims_to',
                'category',
                'description'
            ]);
        });
    }
};