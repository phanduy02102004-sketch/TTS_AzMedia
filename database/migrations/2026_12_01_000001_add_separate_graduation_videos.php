<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeparateGraduationVideos extends Migration
{
    public function up()
    {
        Schema::table('intern_graduations', function (Blueprint $table) {
            foreach (['personal', 'group'] as $type) {
                $table->boolean($type . '_video_submitted')->nullable();
                $table->text($type . '_video_link')->nullable();
                $table->boolean($type . '_video_consent')->default(false);
                $table->boolean($type . '_video_public')->default(false);
            }
        });
    }

    public function down()
    {
        Schema::table('intern_graduations', function (Blueprint $table) {
            $table->dropColumn(['personal_video_submitted', 'personal_video_link', 'personal_video_consent', 'personal_video_public', 'group_video_submitted', 'group_video_link', 'group_video_consent', 'group_video_public']);
        });
    }
}
