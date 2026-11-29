<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpandMbtiCandidateTestProfile extends Migration
{
    public function up()
    {
        Schema::table('candidate_test_personalities', function (Blueprint $table) {
            $table->char('mbti_sensing', 1)->nullable()->after('mbti_energy');
            $table->char('mbti_lifestyle', 1)->nullable()->after('mbti_decision');
        });

        DB::statement('ALTER TABLE candidate_test_personalities MODIFY mbti_code VARCHAR(4) NULL');
    }

    public function down()
    {
        Schema::table('candidate_test_personalities', function (Blueprint $table) {
            $table->dropColumn(['mbti_sensing', 'mbti_lifestyle']);
        });

        DB::table('candidate_test_personalities')->whereNotNull('mbti_code')->update([
            'mbti_code' => DB::raw('LEFT(mbti_code, 2)'),
        ]);
        DB::statement('ALTER TABLE candidate_test_personalities MODIFY mbti_code CHAR(2) NULL');
    }
}
