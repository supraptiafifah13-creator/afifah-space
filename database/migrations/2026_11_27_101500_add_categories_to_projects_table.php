<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->json('categories')->nullable();
        });

        foreach (DB::table('projects')->select('id', 'category')->get() as $project) {
            $categories = match ($project->category) {
                'web_only' => ['web'],
                'web_mobile' => ['web', 'mobile'],
                'web' => ['web', 'gis'],
                'mobile' => ['mobile'],
                'ai' => ['ai'],
                default => ['web'],
            };

            DB::table('projects')
                ->where('id', $project->id)
                ->update(['categories' => json_encode($categories)]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('categories');
        });
    }
};
