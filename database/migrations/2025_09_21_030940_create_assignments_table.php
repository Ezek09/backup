<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            // Just create the columns, NO foreign keys yet
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('pond_id')->nullable();
            $table->unsignedBigInteger('net_id')->nullable();

            $table->string('task');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
