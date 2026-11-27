<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('role');
            $table->string('category')->default('web'); // mobile | web | ai
            $table->string('badge_label')->nullable();
            $table->text('summary');
            $table->string('tech_stack'); // pisahkan dengan koma, misal: Laravel, PHP, MySQL
            $table->text('highlights'); // pisahkan per baris (1 baris = 1 poin detail)
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};