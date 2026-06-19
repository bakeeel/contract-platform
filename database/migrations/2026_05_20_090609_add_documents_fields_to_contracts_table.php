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
        Schema::table('contracts', function (Blueprint $table) {
            // إضافة حقل مستندات الطرف الأول بعد حقل الممثل
            $table->string('p1_documents')->nullable()->after('p1_representative');
            
            // إضافة حقل مستندات الطرف الثاني بعد حقل الممثل
            $table->string('p2_documents')->nullable()->after('p2_representative');
        });
    }
    
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['p1_documents', 'p2_documents']);
        });
    }
};
