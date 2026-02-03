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
    Schema::table('users', function (Blueprint $table) {
        $table->enum('hr_status', ['none','pending','approved','rejected'])->default('none')->after('role');
        $table->timestamp('hr_approved_at')->nullable()->after('hr_status');
        $table->foreignId('hr_approved_by')->nullable()->after('hr_approved_at')->constrained('users');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
