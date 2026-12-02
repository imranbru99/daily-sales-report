<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0013_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->date('happened_on')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->string('attachment_ref');
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->boolean('public_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0013_diary');
    }
};
