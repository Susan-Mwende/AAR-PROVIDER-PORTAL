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
        Schema::table('files', function (Blueprint $table) {
            $table->integer('upload_count')->default(0)->after('filename');
            $table->bigInteger('total_size')->default(0)->after('upload_count');
            $table->string('upload_ip')->nullable()->after('total_size');
            $table->unsignedBigInteger('uploaded_by')->nullable()->after('upload_ip');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['upload_count', 'total_size', 'upload_ip', 'uploaded_by']);
        });
    }
};
