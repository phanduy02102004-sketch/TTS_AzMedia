<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReviewEvidenceLinksToInternGraduations extends Migration
{
    public function up()
    {
        Schema::table('intern_graduations', function (Blueprint $table) {
            $table->json('review_evidence_links')->nullable();
        });
    }

    public function down()
    {
        Schema::table('intern_graduations', function (Blueprint $table) {
            $table->dropColumn('review_evidence_links');
        });
    }
}
