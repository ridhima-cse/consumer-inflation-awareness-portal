<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wpi_commodities', function (Blueprint $table) {
            $table->string('commodity_code')->nullable()->change();
            $table->string('level')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('wpi_commodities', function (Blueprint $table) {
            $table->string('commodity_code')->nullable(false)->change();
            $table->string('level')->nullable(false)->change();
        });
    }
};