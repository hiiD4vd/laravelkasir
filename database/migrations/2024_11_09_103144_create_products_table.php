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
            $table->string('name');
            $table->string('photo')->nullable();
            $table->integer('stock');
            $table->decimal('price', 10, 2);
            $table->foreignId('category_id')->constrained();
            $table->foreignId('supplier_id')->nullable()->constrained();
            $table->decimal('harga_beli', 10, 2)->nullable(); // harga beli
            $table->decimal('harga_jual', 10, 2)->nullable(); // harga jual
            $table->timestamps();
            $table->softDeletes();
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
