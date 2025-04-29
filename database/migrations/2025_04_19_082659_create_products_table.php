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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained();
            $table->string('title');
            $table->string('description');
            $table->text('content');
            $table->integer('price');
            $table->integer('discount_price')->nullable();
            $table->float('rate', 3,1)->default(0.0);
            $table->integer('rate_total')->default(0);
            $table->integer('rate_count')->default(0);
            $table->integer('total_good_likes');
            $table->integer('total_bad_likes');
            $table->string('image_url')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
