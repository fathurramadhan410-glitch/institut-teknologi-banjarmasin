<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('researchers', function (Blueprint $table) {
            $table->foreignId('faculty_id')->nullable()->after('nidn')->constrained('faculties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('researchers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('faculty_id');
        });
    }
};
