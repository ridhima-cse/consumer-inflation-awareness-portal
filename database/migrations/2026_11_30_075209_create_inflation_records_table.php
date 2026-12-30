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
       Schema::create('inflation_records', function (Blueprint $table) {
    $table->id();

    $table->foreignId('category_id')
          ->constrained('categories')
          ->onDelete('cascade');

    $table->string('commodity_name')->nullable();
    $table->date('record_date');
    $table->decimal('index_value', 10, 2);
    $table->timestamps();

    $table->unique(['category_id', 'commodity_name', 'record_date']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inflation_records');
    }
};
