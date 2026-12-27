<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0)->after('primary');
        });

        // NUMBER THE EXISTING PRIMARY CATEGORIES BY ID SO THEIR CURRENT ORDER IS KEPT
        DB::table('categories')
            ->where('primary', true)
            ->orderBy('id')
            ->pluck('id')
            ->each(fn (int $id, int $index) => DB::table('categories')
                ->where('id', $id)
                ->update(['sort_order' => $index + 1]));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
