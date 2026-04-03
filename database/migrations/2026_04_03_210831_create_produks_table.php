<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id(); 
            $table->string('nama_produk', 255); 
            $table->decimal('harga', 10, 2);
            
            $table->unsignedBigInteger('supplier_id'); 
            
            $table->foreign('supplier_id')
                  ->references('id')
                  ->on('suppliers')
                  ->onUpdate('cascade'); 

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};