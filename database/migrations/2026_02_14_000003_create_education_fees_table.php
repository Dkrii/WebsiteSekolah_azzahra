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
        Schema::create('education_fees', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 30);
            $table->unsignedBigInteger('registration_fee')->default(0);
            $table->unsignedBigInteger('entrance_fee')->default(0);
            $table->unsignedBigInteger('monthly_fee')->default(0);
            $table->string('discount_note')->nullable();
            $table->string('installment_note')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education_fees');
    }
};

