<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('mpa_spaces', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('aux', 255)->nullable()->change();
        });

        Schema::table('mpa_logs', function (Blueprint $table) {
            $table->string('subject', 255)->change();
        });
    }

    public function down(): void
    {
        Schema::table('mpa_spaces', function (Blueprint $table) {
            $table->string('name', 80)->change();
            $table->string('aux', 120)->nullable()->change();
        });

        Schema::table('mpa_logs', function (Blueprint $table) {
            $table->string('subject', 150)->change();
        });
    }
};