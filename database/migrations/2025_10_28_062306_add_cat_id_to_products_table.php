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
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('cat_id')->nullable();
            $table->foreign('cat_id')->references(columns: 'id')->on(table: 'categeries')->onDelete('cascade');
        });
    }

};
