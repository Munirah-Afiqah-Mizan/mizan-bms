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
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('payment_evidence', 500)->nullable()->after('notes');
            $table->string('payment_evidence_name', 255)->nullable()->after('payment_evidence');
            $table->timestamp('evidence_uploaded_at')->nullable()->after('payment_evidence_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['payment_evidence', 'payment_evidence_name', 'evidence_uploaded_at']);
        });
    }
};
