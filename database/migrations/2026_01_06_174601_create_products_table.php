<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();      // kode / barcode produk
            $table->string('name');                // nama produk
            $table->decimal('price', 12, 2);       // harga
            $table->integer('stock')->default(0);  // stok
            $table->string('unit')->default('pcs');// satuan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
