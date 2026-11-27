<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('portfolio_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->default('Nur Afifah Uswatun Khasanah');
            $table->string('short_name')->default('Nur Afifah U. K.');
            $table->string('headline_role')->default('FULLSTACK DEVELOPER | IT & ADMINISTRATIVE SUPPORT');
            $table->string('gpa')->default('3.91 / 4.00');
            $table->string('education_degree')->default('Sarjana Terapan Teknik Informatika');
            $table->string('education_school')->default('Universitas Harkat Negeri');
            $table->text('summary');
            $table->text('about_paragraph_1');
            $table->text('about_paragraph_2')->nullable();
            $table->string('location')->default('Tegal, Central Java, Indonesia');
            $table->string('phone')->default('087862070973');
            $table->string('email')->default('nurafifahuswatunkh@gmail.com');
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('languages_text')->default("Indonesian (Active)\nEnglish (EPT Score 620)");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_profiles');
    }
};