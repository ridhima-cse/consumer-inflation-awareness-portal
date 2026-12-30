<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wpi_monthly_indices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wpi_commodity_id')
                ->constrained('wpi_commodities')
                ->cascadeOnDelete();

            $table->date('record_month');
            $table->decimal('index_value', 12, 2);
            $table->string('publication_status')->nullable();

            $table->timestamps();

            $table->unique([
                'wpi_commodity_id',
                'record_month'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wpi_monthly_indices');
    }
};
