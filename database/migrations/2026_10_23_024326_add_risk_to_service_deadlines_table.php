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
        Schema::table('service_deadlines', function (Blueprint $table) {
            $table->decimal('risk_score', 5, 2)->nullable()->after('notes'); // 0.00 - 100.00
            $table->enum('risk_level', ['Low', 'Medium', 'High'])->nullable()->after('risk_score');
            $table->timestamp('calculated_at')->nullable()->after('risk_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_deadlines', function (Blueprint $table) {
            $table->dropColumn(['risk_score', 'risk_level', 'calculated_at']);
        });
    }
};
