<?php

use Database\Seeders\AZMediaEmailTemplateSeeder;
use Illuminate\Database\Migrations\Migration;

class InstallRecruitmentEmailTemplates extends Migration
{
    public function up()
    {
        (new AZMediaEmailTemplateSeeder())->run();
    }

    public function down()
    {
        // Retain editable templates when rolling back so customizations are preserved.
    }
}
