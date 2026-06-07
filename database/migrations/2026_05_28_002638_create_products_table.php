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
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete(); // علاقة مع جدول المتاجر
        
            $table->string('name'); // اسم المنتج
            $table->string('slug')->unique(); // رابط المنتج   SEO friendly URL
            $table->text('description')->nullable(); // وصف المنتج
            $table->decimal('price', 10, 2); // سعر المنتج  كحد أقصى 99999999.99
            $table->decimal('discount_price', 10, 2)->nullable(); // سعر الخصم (اختياري)
            $table->integer('stock')->default(0); // كمية المنتج في المخزون
            $table->string('cover_image'); // صورة المنتج   
            $table->enum('status', ['active', 'draft','out_of_stock'])->default('active'); // حالة المنتج (نشط، غير نشط,انتهاء المخزون ) لانه ينتظر موافقة الادمن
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
