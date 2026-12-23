<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->nullOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->enum('jenjang', ['D4', 'S1', 'S2', 'S3']);
            $table->string('akreditasi', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('prospek_karier')->nullable();
            $table->boolean('is_pascasarjana')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};