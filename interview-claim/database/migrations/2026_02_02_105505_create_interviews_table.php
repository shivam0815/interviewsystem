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
    Schema::create('interviews', function (Blueprint $table) {
        $table->id();

        $table->foreignId('job_post_id')->constrained('job_posts');
        $table->foreignId('hr_id')->constrained('users');

        $table->foreignId('candidate_user_id')->nullable()->constrained('users');

        $table->string('candidate_name');
        $table->string('candidate_email')->nullable();
        $table->string('candidate_phone', 20)->nullable();

        $table->dateTime('schedule_at');
        $table->enum('mode', ['online','offline'])->default('online');
        $table->string('meeting_link')->nullable();
        $table->string('address')->nullable();

        $table->enum('status', ['scheduled','claimed','present_confirmed','done','cancelled'])
              ->default('scheduled');

        $table->timestamp('candidate_confirmed_at')->nullable();
        $table->timestamp('interview_done_at')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
