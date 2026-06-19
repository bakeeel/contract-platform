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
            // إضافة حقل مسار الشعار الثاني
            $table->string('p2_logo_path')->nullable()->after('p1_logo_path'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            // حذف الحقل عند التراجع عن الـ Migration
            $table->dropColumn('p2_logo_path');
        });
    }
};
