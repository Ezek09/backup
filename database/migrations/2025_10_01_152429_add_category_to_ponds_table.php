<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('ponds', 'category')) {
            Schema::table('ponds', function (Blueprint $table) {
                $table->enum('category', ['mud', 'concrete'])->default('mud')->after('type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ponds', 'category')) {
            Schema::table('ponds', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
