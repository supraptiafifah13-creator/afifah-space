<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('portfolio_profiles', function (Blueprint $table) {
            $table->string('education_years')->nullable()->after('education_school');
            $table->text('languages_text')->change();
        });

        DB::table('portfolio_profiles')->orderBy('id')->chunkById(100, function ($profiles) {
            foreach ($profiles as $profile) {
                $school = (string) $profile->education_school;
                $separator = ' · ';
                $separatorPosition = strrpos($school, $separator);
                $updates = [];

                if ($separatorPosition !== false) {
                    $updates['education_school'] = trim(substr($school, 0, $separatorPosition));
                    $updates['education_years'] = trim(substr($school, $separatorPosition + strlen($separator)));
                }

                $languages = preg_split('/\s*·\s*|\r\n|\r|\n/u', trim((string) $profile->languages_text), -1, PREG_SPLIT_NO_EMPTY);
                if (count($languages) > 1) {
                    $updates['languages_text'] = implode("\n", $languages);
                }

                if ($updates !== []) {
                    DB::table('portfolio_profiles')->where('id', $profile->id)->update($updates);
                }
            }
        });
    }

    public function down(): void
    {
        DB::table('portfolio_profiles')->orderBy('id')->chunkById(100, function ($profiles) {
            foreach ($profiles as $profile) {
                $updates = [];
                if ($profile->education_years) {
                    $updates['education_school'] = trim($profile->education_school . ' · ' . $profile->education_years);
                }

                $languages = preg_split('/\r\n|\r|\n/u', trim((string) $profile->languages_text), -1, PREG_SPLIT_NO_EMPTY);
                if (count($languages) > 1) {
                    $updates['languages_text'] = implode(' · ', $languages);
                }

                if ($updates !== []) {
                    DB::table('portfolio_profiles')->where('id', $profile->id)->update($updates);
                }
            }
        });

        Schema::table('portfolio_profiles', function (Blueprint $table) {
            $table->dropColumn('education_years');
            $table->string('languages_text', 255)->default("Indonesian (Active)\nEnglish (EPT Score 620)")->change();
        });
    }
};
