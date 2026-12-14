<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddUniqueContactDetailsToCandidatesTable extends Migration
{
    /**
     * Each candidate account has one distinct email address and phone number.
     */
    public function up()
    {
        // Duplicate legacy phone values may be cleared without deleting the candidate.
        if (Schema::hasColumn('candidates', 'phone')) {
            DB::statement('ALTER TABLE `candidates` MODIFY `phone` VARCHAR(255) NULL');
        }

        if (!$this->indexExists('candidates_email_unique')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->unique('email', 'candidates_email_unique');
            });
        }

        if (!$this->indexExists('candidates_phone_unique')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->unique('phone', 'candidates_phone_unique');
            });
        }
    }

    public function down()
    {
        if ($this->indexExists('candidates_email_unique')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->dropUnique('candidates_email_unique');
            });
        }

        if ($this->indexExists('candidates_phone_unique')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->dropUnique('candidates_phone_unique');
            });
        }
    }

    private function indexExists($indexName)
    {
        return !empty(DB::select('SHOW INDEX FROM candidates WHERE Key_name = ?', [$indexName]));
    }
}
