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
        Schema::create('clients', function (Blueprint $table) {
            $table->id('client_ID');
            $table->foreignId('admin_ID')->constrained('admins', 'admin_ID')->onDelete('cascade');
            $table->string('client_name', 100);
            $table->string('client_email', 100)->unique();
            $table->string('client_password', 255);
            $table->string('client_company_name', 150)->nullable();
            $table->string('client_register_num', 50)->nullable();
            $table->string('client_contact_person', 100)->nullable();
            $table->string('client_phone', 20)->nullable();
            $table->string('client_address', 255)->nullable();
            $table->date('client_financial_year_end')->nullable();
            $table->boolean('profile_complete')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
