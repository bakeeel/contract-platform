<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::table('contracts', function (Blueprint $table) {
        // حقول الطرف الأول
        $table->string('p1_unified_id')->nullable();
        $table->date('p1_cr_date')->nullable();
        $table->string('p1_address')->nullable();
        $table->string('p1_email')->nullable();
        $table->string('p1_phone')->nullable();
        $table->string('p1_representative')->nullable();

        // حقول الطرف الثاني
        $table->string('p2_unified_id')->nullable();
        $table->date('p2_cr_date')->nullable();
        $table->string('p2_address')->nullable();
        $table->string('p2_email')->nullable();
        $table->string('p2_phone')->nullable();
        $table->string('p2_representative')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn([
                 'p1_unified_id', 'p1_cr_date', 'p1_address', 'p1_email', 'p1_phone', 'p1_representative',
                'p2_unified_id', 'p2_cr_date', 'p2_address', 'p2_email', 'p2_phone', 'p2_representative'
            ]);
        });
    }
};
