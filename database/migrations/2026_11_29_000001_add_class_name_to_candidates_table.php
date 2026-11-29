<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClassNameToCandidatesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('candidates', 'class_name')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->string('class_name')->nullable()->after('major');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('candidates', 'class_name')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->dropColumn('class_name');
            });
        }
    }
}
