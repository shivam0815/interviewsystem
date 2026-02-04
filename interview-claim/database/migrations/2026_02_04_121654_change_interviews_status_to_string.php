<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->string('status', 50)->default('scheduled')->change();
        });
    }

    public function down(): void
    {
        // optional: if you want to revert back to enum (skip)
    }
};

