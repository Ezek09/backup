<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create 'ponds' table only if it doesn't exist
        if (!Schema::hasTable('ponds')) {
            Schema::create('ponds', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->enum('type', ['growout', 'fingerlings', 'breeders'])->default('growout');
                $table->enum('category', ['mud', 'concrete'])->default('mud');
                $table->decimal('area', 8, 2)->nullable();
                $table->string('location')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
