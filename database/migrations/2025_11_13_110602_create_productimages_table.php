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
        Schema::create('productimages', function (Blueprint $table) {
            $table->id();
            $table->text('imagepath')->nullable();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();   // relation with products
            $table->timestamps();
        });
    }

};
