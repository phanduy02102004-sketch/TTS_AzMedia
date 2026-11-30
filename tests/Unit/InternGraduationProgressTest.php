<?php

namespace Tests\Unit;

use App\Models\InternGraduation;
use Carbon\Carbon;
use Tests\TestCase;

class InternGraduationProgressTest extends TestCase
{
    public function test_completion_requires_all_checklist_items_test_and_signature()
    {
        $graduation = $this->completedCoreChecklist();

        $this->assertSame(83, $graduation->progress_percent);
        $this->assertFalse($graduation->isReadyForCompletionConfirmation());

        $graduation->exit_test_score = 80;
        $graduation->exit_test_completed_at = Carbon::now();

        $this->assertSame(92, $graduation->progress_percent);
        $this->assertTrue($graduation->isReadyForCompletionConfirmation());

        $graduation->completion_signature = 'data:image/png;base64,signature';
        $graduation->completion_confirmed_at = Carbon::now();

        $this->assertSame(100, $graduation->progress_percent);
    }

    public function test_incomplete_checklist_cannot_open_completion_confirmation()
    {
        $graduation = $this->completedCoreChecklist();
        $graduation->review_proof_link = null;
        $graduation->exit_test_score = 100;
        $graduation->exit_test_completed_at = Carbon::now();

        $this->assertFalse($graduation->isCoreChecklistComplete());
        $this->assertFalse($graduation->isReadyForCompletionConfirmation());
    }

    private function completedCoreChecklist()
    {
        return new InternGraduation([
            'survey_1_completed' => true,
            'survey_2_completed' => true,
            'survey_proof_link' => 'https://example.test/survey',
            'report_draft_submitted' => true,
            'report_final_submitted' => true,
            'appointment_booked' => true,
            'referral_completed' => true,
            'word_report_submitted' => true,
            'video_submitted' => true,
            'review_map1' => true,
            'review_map2' => true,
            'review_page_homes' => true,
            'review_page_media' => true,
            'review_page_hr' => true,
            'review_proof_link' => 'https://example.test/reviews',
        ]);
    }

    public function test_separate_evidence_requires_a_link_for_each_channel()
    {
        $graduation = $this->completedCoreChecklist();
        $graduation->review_evidence_links = ['map1' => 'https://example.test/maps'];
        $this->assertFalse($graduation->isCoreChecklistComplete());
        $graduation->review_evidence_links = array_fill_keys(['map1', 'map2', 'page_homes', 'page_media', 'page_hr'], 'https://example.test/proof');
        $this->assertTrue($graduation->isCoreChecklistComplete());
    }

    public function test_new_video_checklist_requires_both_distinct_submissions_and_links()
    {
        $graduation = $this->completedCoreChecklist();
        $this->assertTrue($graduation->hasCompletedVideos()); // Existing combined record remains valid.
        $graduation->personal_video_submitted = true;
        $graduation->personal_video_link = 'https://example.test/personal';
        $graduation->group_video_submitted = false;
        $this->assertFalse($graduation->hasCompletedVideos());
        $graduation->group_video_submitted = true;
        $this->assertFalse($graduation->hasCompletedVideos());
        $graduation->group_video_link = 'https://example.test/group';
        $this->assertTrue($graduation->hasCompletedVideos());
    }

}
