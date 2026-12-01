<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Limpiar tablas mpa_* previas en orden inverso para evitar conflictos de llaves foráneas
        Schema::dropIfExists('mpa_logs');
        Schema::dropIfExists('mpa_docs');
        Schema::dropIfExists('mpa_tests');
        Schema::dropIfExists('mpa_progress');
        Schema::dropIfExists('mpa_software');
        Schema::dropIfExists('mpa_spaces');
        Schema::dropIfExists('mpa_people');
        Schema::dropIfExists('mpa_semesters');

        Schema::create('mpa_semesters', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->timestamps();
        });

        Schema::create('mpa_people', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->string('name', 120);
            $table->enum('type', ['Auxiliar', 'Aprendiz']);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('mpa_spaces', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->string('name', 80);
            $table->unsignedInteger('qty')->default(0);
            $table->string('aux', 120)->nullable();
            $table->string('period', 40)->default('Semestral');
            $table->timestamps();
        });

        Schema::create('mpa_software', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->string('name', 120);
            $table->timestamps();
        });

        Schema::create('mpa_progress', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->enum('phase', ['imagen', 'clonacion']);
            $table->foreignId('space_id')->constrained('mpa_spaces')->cascadeOnDelete();
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status', 40)->default('Pendiente');
            $table->date('date')->nullable();
            $table->text('notes')->nullable();
            $table->string('aux', 120)->nullable();
            $table->timestamps();

            $table->unique(['semester', 'phase', 'space_id']);
        });

        Schema::create('mpa_tests', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->foreignId('software_id')->constrained('mpa_software')->cascadeOnDelete();
            $table->string('software_name', 120);
            $table->string('teacher', 120);
            $table->string('aux', 120)->nullable();
            $table->date('date')->nullable();
            $table->string('status', 40)->default('Pendiente');
            $table->string('approval', 40)->default('Pendiente');
            $table->string('workflow', 5)->default('No');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('mpa_docs', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->foreignId('person_id')->constrained('mpa_people')->cascadeOnDelete();
            $table->string('person_name', 120);
            $table->string('person_type', 30);
            $table->string('type', 80);
            $table->string('status', 30)->default('Pendiente');
            $table->date('date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('mpa_logs', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10)->index();
            $table->string('phase', 60);
            $table->string('subject', 150);
            $table->string('person', 120)->nullable();
            $table->string('detail', 255);
            $table->string('status', 40);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->text('notes')->nullable();
            $table->date('date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mpa_logs');
        Schema::dropIfExists('mpa_docs');
        Schema::dropIfExists('mpa_tests');
        Schema::dropIfExists('mpa_progress');
        Schema::dropIfExists('mpa_software');
        Schema::dropIfExists('mpa_spaces');
        Schema::dropIfExists('mpa_people');
        Schema::dropIfExists('mpa_semesters');
    }
};