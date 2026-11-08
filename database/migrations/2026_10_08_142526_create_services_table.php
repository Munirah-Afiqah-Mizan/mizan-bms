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
        Schema::create('services', function (Blueprint $table) {
            $table->id('service_ID');
            $table->foreignId('admin_ID')->constrained('admins', 'admin_ID')->onDelete('cascade');
            $table->string('service_name', 100);
            $table->text('service_description')->nullable();
            $table->boolean('involves_ssm')->default(false);
            $table->boolean('involves_lhdn')->default(false);
            $table->boolean('involves_epf')->default(false);
            $table->boolean('involves_socso')->default(false);
            $table->boolean('involves_hrdcorp')->default(false);
            $table->boolean('involves_sst')->default(false);
            $table->enum('billing_cycle', ['One-time', 'Monthly', 'Quarterly', 'Annual'])->default('One-time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
