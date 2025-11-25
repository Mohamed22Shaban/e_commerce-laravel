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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('user_id')->nullable();    // relation with user فقط مؤقته
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();    // المفروض استخدم العلاقه الاساسيه دي

            $table->integer('quantity');
            
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();   // relation with products
            $table->timestamps();
        });
    }

};
