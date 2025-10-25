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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('start_date');
            $table->string('end_date');
            $table->string('product_name')->index();
            $table->string('slug')->index();
            $table->integer('installment_months')->nullable();
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('monthly_payment', 16, 2)->default(0);
            $table->string('cash_discount')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
