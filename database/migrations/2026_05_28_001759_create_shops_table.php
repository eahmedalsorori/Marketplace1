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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name');// اسم المتجر
            $table->string('slug')->unique(); // رابط المتجر
            $table->text('description')->nullable(); // وصف المتجر
            $table->string('logo')->nullable(); // شعار المتجر
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // مالك المتجر (علاقة مع جدول المستخدمين)
            $table->enum('status', ['pending','approved', 'suspended'])->default('pending'); // حالة المتجر (قيد الانتظار، معتمد، معلق) لانه ينتظر موافقة الادمن
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
