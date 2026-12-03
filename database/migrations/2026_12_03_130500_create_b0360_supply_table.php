<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0360_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->string('tax_number');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->date('next_delivery')->nullable();
            $table->boolean('preferred')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0360_supply');
    }
};
