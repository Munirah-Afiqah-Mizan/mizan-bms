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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id('invoice_ID');
            $table->foreignId('request_ID')->constrained('service_requests', 'request_ID')->onDelete('cascade');
            $table->string('invoice_number', 50)->unique(); // INV-2024-0001
            $table->decimal('base_amount', 10, 2)->default(0.00);
            $table->decimal('addon_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->text('addon_description')->nullable();
            $table->enum('status', ['Unpaid', 'Paid'])->default('Unpaid');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
