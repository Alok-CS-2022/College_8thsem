<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('certificate_number')->nullable()->unique()->after('id');
            $table->string('verification_code', 32)->nullable()->unique()->after('certificate_number');
            $table->string('qr_path')->nullable()->after('pdf_path');
            $table->enum('lifecycle_status', ['generated', 'active', 'expired', 'revoked'])
                ->default('active')->after('status');
            $table->string('revocation_reason')->nullable()->after('lifecycle_status');
            $table->timestamp('revoked_at')->nullable()->after('revocation_reason');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn([
                'certificate_number', 'verification_code', 'qr_path',
                'lifecycle_status', 'revocation_reason', 'revoked_at',
            ]);
        });
    }
};
