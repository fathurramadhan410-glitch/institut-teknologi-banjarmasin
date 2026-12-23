<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('researcher_id')->constrained('researchers')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->enum('kategori', ['riset', 'publikasi']);
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('judul');
            $table->text('abstrak');
            $table->string('tautan_eksternal')->nullable();
            $table->timestamps();

            $table->index(['kategori', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
