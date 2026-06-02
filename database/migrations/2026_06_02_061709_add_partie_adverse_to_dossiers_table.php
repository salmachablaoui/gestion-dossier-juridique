<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            $table->foreignId('partie_adverse_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->string('partie_adverse_nom')->nullable();
            $table->string('partie_adverse_type')->nullable()->default('client_existant');
            $table->text('partie_adverse_infos')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            $table->dropForeign(['partie_adverse_id']);
            $table->dropColumn(['partie_adverse_id', 'partie_adverse_nom', 'partie_adverse_type', 'partie_adverse_infos']);
        });
    }
};