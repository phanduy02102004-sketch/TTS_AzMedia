<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternAttendancePeriod extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['started_at' => 'datetime', 'ended_at' => 'datetime'];

    public static function syncApplication(Application $application)
    {
        $period = static::where('application_id', $application->id)->whereNull('ended_at')->first();
        if ($application->attendanceEligible()) {
            if (!$period) {
                static::create([
                    'application_id' => $application->id,
                    'candidate_id' => $application->candidate_id,
                    'started_at' => now(),
                ]);
            }
        } elseif ($period) {
            $period->update(['ended_at' => now()]);
        }
    }
}
