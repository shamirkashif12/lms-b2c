<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table): void {
            $table->string('lecturer_name')->nullable()->after('title');
            $table->string('duration')->nullable()->after('price');
            $table->string('difficulty_level')->nullable()->after('duration');
            $table->text('what_you_learn')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table): void {
            $table->dropColumn(['lecturer_name', 'duration', 'difficulty_level', 'what_you_learn']);
        });
    }
};
