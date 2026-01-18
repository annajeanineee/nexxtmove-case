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
        Schema::create('properties', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('price_cents')->index();
            $table->string('street')->nullable();
            $table->unsignedSmallInteger('house_number')->nullable();
            $table->string('house_number_addition', 8)->nullable();
            $table->string('postal_code', 16)->nullable();
            $table->string('city')->index();
            $table->string('status')->index();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
