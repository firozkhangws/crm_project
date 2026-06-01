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

            $table->id();

            $table->string('invoice_format');

            $table->date('invoice_date');

            $table->date('due_date');

            $table->string('payment_terms');

            $table->foreignId('client_id')->constrained('clients');

            $table->text('items');

            $table->string('tax_type');

            $table->string('tax_rate');

            $table->string('apply_tax_on');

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
