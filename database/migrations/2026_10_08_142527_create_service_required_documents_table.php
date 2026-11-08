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
        Schema::create('service_required_documents', function (Blueprint $table) {
            $table->id('required_doc_ID');
            $table->foreignId('service_ID')->constrained('services', 'service_ID')->onDelete('cascade');
            $table->string('document_name', 150);
            $table->text('document_description')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_required_documents');
    }
};
