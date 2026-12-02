<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0013_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('item_name');
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->boolean('quality_ok')->default(false);
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0013_supply');
    }
};
