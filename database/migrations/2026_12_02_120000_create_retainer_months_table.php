<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retainer_months', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('month');
            $table->decimal('used', 12, 2)->default(0);
            $table->decimal('left', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retainer_months');
    }
};
