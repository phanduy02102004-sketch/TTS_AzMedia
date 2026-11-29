<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternAttendance extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['checked_in_at' => 'datetime'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
