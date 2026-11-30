<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternGraduation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted()
    {
        static::saved(function (self $graduation) {
            if ($graduation->application_id && ($graduation->wasRecentlyCreated || $graduation->wasChanged('status'))) {
                InternAttendancePeriod::syncApplication($graduation->application()->firstOrFail());
            }
        });
    }

    protected $casts = [
        'survey_1_completed' => 'boolean',
        'survey_2_completed' => 'boolean',
        'report_draft_submitted' => 'boolean',
        'report_final_submitted' => 'boolean',
        'hard_copy_submitted' => 'boolean',
        'appointment_booked' => 'boolean',
        'referral_completed' => 'boolean',
        'word_report_submitted' => 'boolean',
        'video_submitted' => 'boolean',
        'personal_video_submitted' => 'boolean',
        'group_video_submitted' => 'boolean',
        'personal_video_consent' => 'boolean',
        'group_video_consent' => 'boolean',
        'personal_video_public' => 'boolean',
        'group_video_public' => 'boolean',
        'review_map1' => 'boolean',
        'review_map2' => 'boolean',
        'review_page_homes' => 'boolean',
        'review_page_media' => 'boolean',
        'review_page_hr' => 'boolean',
        'review_evidence_links' => 'array',
        'exit_test_answers' => 'array',
        'exit_test_completed_at' => 'datetime',
        'completion_confirmed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    /**
     * Tính toán % tiến độ hoàn thành các tiêu chí
     */
    public function getProgressPercentAttribute()
    {
        $items = array_merge($this->getCoreProgressItems(), [
            (bool) $this->exit_test_completed_at,
            $this->completion_confirmed_at && !empty($this->completion_signature),
        ]);

        $completed = count(array_filter($items));
        return (int) round(($completed / count($items)) * 100);
    }

    public function isReadyForCompletionConfirmation()
    {
        return $this->isCoreChecklistComplete()
            && (bool) $this->exit_test_completed_at;
    }

    public function isCoreChecklistComplete()
    {
        return !in_array(false, $this->getCoreProgressItems(), true);
    }

    private function getCoreProgressItems()
    {
        return [
            $this->survey_1_completed && $this->survey_2_completed,
            !empty($this->survey_proof_link),
            $this->report_draft_submitted,
            $this->report_final_submitted,
            $this->appointment_booked,
            $this->referral_completed,
            $this->word_report_submitted,
            $this->hasCompletedVideos(),
            ($this->review_map1 && $this->review_map2 && $this->review_page_homes && $this->review_page_media && $this->review_page_hr),
            $this->hasReviewEvidence(),
        ];
    }

    public function hasCompletedVideos()
    {
        if ($this->personal_video_submitted === null && $this->group_video_submitted === null) {
            return (bool) $this->video_submitted;
        }
        return $this->personal_video_submitted && $this->group_video_submitted
            && !empty($this->personal_video_link) && !empty($this->group_video_link);
    }

    public function hasReviewEvidence()
    {
        $links = $this->review_evidence_links ?? [];
        // Keep previously submitted shared evidence valid until it is replaced.
        if (empty($links)) {
            return !empty($this->review_proof_link);
        }
        foreach (['map1', 'map2', 'page_homes', 'page_media', 'page_hr'] as $channel) {
            if (empty($links[$channel])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Nhãn badge trạng thái
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'in_progress' => ['label' => 'Đang thực hiện', 'class' => 'bg-amber-100 text-amber-800 border-amber-300'],
            'pending_review' => ['label' => 'Chờ BĐH duyệt', 'class' => 'bg-blue-100 text-blue-800 border-blue-300'],
            'approved' => ['label' => 'Đạt Chuẩn Đầu Ra (Đã cấp mộc)', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
            'needs_update' => ['label' => 'Cần bổ sung hồ sơ', 'class' => 'bg-rose-100 text-rose-800 border-rose-300'],
        ];

        return $badges[$this->status] ?? ['label' => $this->status, 'class' => 'bg-gray-100 text-gray-800 border-gray-300'];
    }
}
