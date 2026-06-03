<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stades', function (Blueprint $table) {
            if (!Schema::hasColumn('stades', 'ordre')) {
                $table->integer('ordre')->default(0)->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stades', function (Blueprint $table) {
            $table->dropColumn('ordre');
        });
    }
};