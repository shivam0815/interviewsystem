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
    Schema::create('wallet_transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

        // + amount = credit, - amount = debit
        $table->integer('amount'); // in rupees (simple), later paise use kar sakte ho
        $table->enum('status', ['pending','approved','rejected'])->default('approved');

        // reasons: interview_bonus, joining_bonus, payout
        $table->string('reason', 50);

        // prevent double credit
        $table->string('reference_type', 50)->nullable();
        $table->unsignedBigInteger('reference_id')->nullable();

        $table->text('note')->nullable();
        $table->timestamps();

        $table->unique(['reason','reference_type','reference_id']);
        $table->index(['user_id','created_at']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
