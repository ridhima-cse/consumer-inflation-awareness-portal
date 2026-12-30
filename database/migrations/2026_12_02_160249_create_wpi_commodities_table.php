<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wpi_commodities', function (Blueprint $table) {
            $table->id();
            $table->string('commodity_code')->unique();
            $table->string('commodity_name');
            $table->string('level');
            $table->decimal('commodity_weight', 12, 5)->nullable();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('wpi_commodities')
                ->nullOnDelete();
            $table->timestamps();

            $table->index('level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wpi_commodities');
    }
};
