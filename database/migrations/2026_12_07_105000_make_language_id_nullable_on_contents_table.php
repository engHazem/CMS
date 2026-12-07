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
        Schema::table('contents', function (Blueprint $table) {
            $table->dropForeign(['language_id']);
            $table->unsignedBigInteger('language_id')->nullable()->change();
            $table->foreign('language_id')->references('id')->on('languages')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropForeign(['language_id']);
            $table->unsignedBigInteger('language_id')->nullable(false)->change();
            $table->foreign('language_id')->references('id')->on('languages')->noActionOnDelete();
        });
    }
};
