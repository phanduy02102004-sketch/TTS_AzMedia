<?php

use App\Models\Application;
use App\Models\InternAttendancePeriod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInternAttendancePeriods extends Migration
{
    public function up()
    {
        Schema::create('intern_attendance_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->index(['candidate_id', 'started_at', 'ended_at']);
        });

        Application::with(['graduation', 'accessGrant'])->chunkById(500, function ($applications) {
            foreach ($applications as $application) {
                if ($application->attendanceEligible()) {
                    InternAttendancePeriod::syncApplication($application);
                }
            }
        });
    }

    public function down()
    {
        Schema::dropIfExists('intern_attendance_periods');
    }
}
