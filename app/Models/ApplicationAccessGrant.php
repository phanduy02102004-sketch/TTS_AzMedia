<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationAccessGrant extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['granted_at' => 'datetime'];

    protected static function booted()
    {
        static::created(function (self $grant) {
            InternAttendancePeriod::syncApplication(Application::findOrFail($grant->application_id));
        });
    }
}
