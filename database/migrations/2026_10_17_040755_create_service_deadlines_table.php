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
        Schema::create('service_deadlines', function (Blueprint $table) {
            $table->id('deadline_ID');
            $table->foreignId('request_ID')->constrained('service_requests', 'request_ID')->onDelete('cascade');
            $table->date('deadline_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_deadlines');
    }
};
