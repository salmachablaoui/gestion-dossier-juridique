// database/migrations/YYYY_MM_DD_HHMMSS_create_notifications_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // dossier_created, document_validated, etc.
            $table->json('data'); // Contient title, message, link, etc.
            $table->timestamp('read_at')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'read_at']);
            $table->index(['type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};