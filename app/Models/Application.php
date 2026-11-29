<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    public const ACCESS_EMAILS = ['test_invitation', 'screening_approved', 'offer_congrats'];

    public const ENTRY_TEST = 1;
    public const ATTENDANCE = 2;
    public const GRADUATION = 3;

    public const INTERN_FEATURES = [
        self::ENTRY_TEST => 'Chuẩn đầu vào',
        self::ATTENDANCE => 'Điểm danh',
        self::GRADUATION => 'Chuẩn đầu ra',
    ];

    public const INTERNSHIP_STATUSES = [
        'pending' => 'Chờ ứng tuyển',
        'active' => 'Đang thực tập',
        'completed' => 'Đã hoàn thành',
        'ended' => 'Kết thúc',
    ];

    protected $guarded = [];
    protected $casts = ['intern_permissions' => 'array'];

    protected static function booted()
    {
        static::saved(function (self $application) {
            if ($application->wasRecentlyCreated || $application->wasChanged(['status', 'internship_status', 'intern_permissions'])) {
                InternAttendancePeriod::syncApplication($application->fresh());
            }
        });
    }

    public function accessGrant()
    {
        return $this->hasOne(ApplicationAccessGrant::class);
    }

    public function activitiesOpen()
    {
        return !in_array($this->status, ['applied', 'rejected'], true) && $this->accessGrant !== null;
    }

    public function getEffectiveInternshipStatusAttribute()
    {
        if ($this->status === 'rejected') {
            return 'ended';
        }

        return $this->internship_status ?? (optional($this->graduation)->status === 'approved'
            ? 'completed' : ($this->status === 'offered' ? 'active' : 'pending'));
    }

    public function getInternshipStatusLabelAttribute()
    {
        return self::INTERNSHIP_STATUSES[$this->effective_internship_status];
    }

    public function defaultInternPermissions()
    {
        if (in_array($this->status, ['applied', 'rejected'], true)) {
            return [];
        }

        if ($this->activitiesOpen()) {
            return array_keys(self::INTERN_FEATURES);
        }

        return $this->graduation ? [self::GRADUATION] : [];
    }

    public function allowsInternFeature(int $feature, bool $write = false)
    {
        $status = $this->effective_internship_status;
        return $status !== 'ended'
            && ($status !== 'completed' || (!$write && $feature !== self::ATTENDANCE))
            && in_array($feature, $this->intern_permissions ?? $this->defaultInternPermissions(), true);
    }

    public function testEligible(bool $write = false)
    {
        return $this->allowsInternFeature(self::ENTRY_TEST, $write)
            && ($this->effective_internship_status !== 'completed' || optional($this->testResult)->completed_at);
    }

    public function attendanceEligible()
    {
        return $this->effective_internship_status === 'active'
            && $this->allowsInternFeature(self::ATTENDANCE, true)
            && optional($this->graduation)->status !== 'approved';
    }

    public function approveActivities($adminId)
    {
        $this->accessGrant()->firstOrCreate([], ['admin_id' => $adminId, 'granted_at' => now()]);
        $this->unsetRelation('accessGrant');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function position()
    {
        return $this->belongsTo(InternshipPosition::class, 'position_id');
    }

    public function testResult()
    {
        return $this->hasOne(CandidateTest::class, 'application_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'application_id');
    }

    public function assignedMentor()
    {
        return $this->belongsTo(Admin::class, 'assigned_mentor_id');
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class, 'application_id');
    }

    public function graduation()
    {
        return $this->hasOne(InternGraduation::class, 'application_id');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'applied' => ['label' => 'Mới nộp', 'class' => 'bg-blue-100 text-blue-800'],
            'screening' => ['label' => 'Duyệt CV', 'class' => 'bg-amber-100 text-amber-800'],
            'test_sent' => ['label' => 'Đã gửi Test', 'class' => 'bg-indigo-100 text-indigo-800'],
            'tested' => ['label' => 'Đã hoàn thành Test', 'class' => 'bg-purple-100 text-purple-800'],
            'interviewing' => ['label' => 'Phỏng vấn', 'class' => 'bg-orange-100 text-orange-800'],
            'offered' => ['label' => 'Nhận thực tập', 'class' => 'bg-emerald-100 text-emerald-800'],
            'rejected' => ['label' => 'Từ chối (Đã gửi mail)', 'class' => 'bg-rose-100 text-rose-800'],
        ];

        return $badges[$this->status] ?? ['label' => $this->status, 'class' => 'bg-gray-100 text-gray-800'];
    }
}
