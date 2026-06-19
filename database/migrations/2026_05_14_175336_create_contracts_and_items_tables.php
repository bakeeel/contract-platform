<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // جدول العقود الأساسي
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique(); // رقم العقد المرجعي
            $table->string('subject'); // موضوع أو عنوان العقد
            $table->string('party_one_name'); // اسم الطرف الأول
            $table->string('party_one_id');   // هوية الطرف الأول
            $table->string('party_two_name'); // اسم الطرف الثاني
            $table->string('party_two_id');   // هوية الطرف الثاني
            $table->longText('party_one_signature')->nullable(); // صورة توقيع الطرف الأول (Base64)
            $table->longText('party_two_signature')->nullable(); // صورة توقيع الطرف الثاني (Base64)
            $table->date('contract_date'); // تاريخ إبرام العقد
            $table->timestamps();
        });

        // جدول بنود العقد (المرونة هنا)
        Schema::create('contract_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->onDelete('cascade'); // الربط بالعقد
            $table->string('item_title'); // عنوان البند (مثلاً: البند الأول)
            $table->text('item_content'); // نص البند التفصيلي
            $table->integer('sort_order')->default(0); // ترتيب البند
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_items');
        Schema::dropIfExists('contracts');
    }
};