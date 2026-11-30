<?php

namespace Tests\Feature;

use App\Mail\AZMediaEmail;
use App\Models\Admin;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\InternAttendance;
use App\Models\InternshipPosition;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class InternActivityAccessTest extends TestCase
{
    use DatabaseTransactions;

    private $candidate;
    private $application;
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->candidate = Candidate::create([
            'name' => 'QA Intern', 'email' => Str::uuid().'@example.test', 'phone' => '0000000000',
            'university' => 'QA School', 'major' => 'QA', 'password' => bcrypt('fixture-intern'),
        ]);
        $this->admin = Admin::create([
            'name' => 'QA Admin', 'email' => Str::uuid().'@example.test', 'password' => bcrypt('fixture-admin'), 'role' => 'admin',
        ]);
        $position = InternshipPosition::create(['title'=>'QA', 'slug'=>(string) Str::uuid(), 'department'=>'QA']);
        $this->application = Application::create([
            'candidate_id' => $this->candidate->id, 'position_id' => $position->id,
            'application_code' => (string) Str::uuid(), 'cv_path' => 'qa.pdf', 'cv_filename' => 'qa.pdf', 'status' => 'applied',
        ]);
    }

    private function loginIntern()
    {
        $this->post(route('azmedia.intern.login.submit'), ['login_id'=>$this->candidate->email, 'password'=>'fixture-intern'])
            ->assertSessionHas('intern_authenticated_id', $this->candidate->id);
    }

    private function loginAdmin()
    {
        $this->post(route('azmedia.login.submit'), ['email'=>$this->admin->email, 'password'=>'fixture-admin'])
            ->assertSessionHas('portal_authenticated_id', $this->admin->id);
    }

    public function test_new_submission_waits_without_sending_an_invitation()
    {
        $this->postJson('/api/v1/apply', [
            'position_id'=>$this->application->position_id, 'name'=>'New Applicant', 'email'=>Str::uuid().'@example.test',
            'phone'=>'0000000000', 'university'=>'QA', 'major'=>'QA', 'working_shift'=>'morning',
        ])->assertCreated();
        $latest = Application::latest('id')->first();
        $this->assertSame('applied', $latest->status);
        $this->assertFalse($latest->activitiesOpen());
        $this->assertFalse($latest->testEligible());
        Mail::assertNothingSent();
    }

    public function test_web_application_goes_to_tracking_and_waits_for_admin()
    {
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('application.pdf', "%PDF-1.4\n%%EOF");
        $email = Str::uuid().'@example.test';
        $uploadDir = sys_get_temp_dir().'/az-qa-'.Str::uuid();
        mkdir($uploadDir);
        $this->app->bind('path.public', fn () => $uploadDir);
        try {
            $response = $this->post(route('azmedia.apply.submit'), [
                'position_id'=>$this->application->position_id, 'name'=>'QA Applicant', 'email'=>$email,
                'phone'=>'0000000000', 'birth_date'=>'2000-01-01', 'university'=>'QA', 'major'=>'QA',
                'working_shift'=>'morning', 'cv_file'=>$file,
            ])->assertSessionHasNoErrors()->assertRedirect();
            $new = Application::where('candidate_id', Candidate::where('email', $email)->firstOrFail()->id)->firstOrFail();
            $response->assertRedirect(route('azmedia.candidate.track', ['code'=>$new->application_code]));
            $this->assertSame('applied', $new->status);
            $this->assertFalse($new->activitiesOpen());
            $this->assertFalse($new->testEligible());
            Mail::assertSent(AZMediaEmail::class);
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($uploadDir);
        }
    }

    public function test_registration_creates_a_personal_account_with_no_activity_grant()
    {
        $email = Str::uuid().'@example.test';
        $this->post(route('azmedia.intern.register.submit'), [
            'name'=>'QA Intern', 'phone'=>'0000000000', 'email'=>$email, 'password'=>'fixture-password',
            'password_confirmation'=>'fixture-password',
        ])->assertRedirect(route('azmedia.intern.dashboard'))->assertSessionHas('intern_authenticated_id');
        Mail::assertNothingSent();
        $this->get(route('azmedia.intern.dashboard'))->assertOk()->assertSee('Chưa có đơn ứng tuyển');
        $this->post(route('azmedia.intern.attendance', $this->application->id))->assertNotFound();
    }

    public function test_approval_opens_personal_actions_and_rejection_revokes_them()
    {
        $this->loginIntern();
        $test = route('azmedia.candidate.test', $this->application->application_code);
        $checkin = route('azmedia.intern.attendance', $this->application->id);
        $dashboard = route('azmedia.intern.dashboard');
        $decision = route('azmedia.portal.candidate.status', $this->application->id);
        $this->get($dashboard)->assertOk()->assertDontSee($checkin, false);
        $this->get($test)->assertForbidden();
        $this->post($test.'/submit')->assertForbidden();
        $this->post($checkin)->assertForbidden();
        $this->getJson('/api/v1/candidate/test/'.$this->application->application_code)->assertForbidden();
        $this->post($decision, ['status'=>'screening'])->assertRedirect(route('azmedia.login'));
        $this->loginAdmin();
        $this->post($decision, ['status'=>'screening'])->assertSessionHas('success');
        $this->get($test)->assertOk();
        $this->getJson('/api/v1/candidate/test/'.$this->application->application_code)->assertOk();
        $this->get($dashboard)->assertOk()->assertDontSee($checkin, false);
        try {
            Carbon::setTestNow('2026-11-27 22:59:59 UTC');
            $this->post(route('azmedia.portal.candidate.intern-access', $this->application->id), [
                'internship_status' => 'active', 'permission_mode' => 'default',
            ])->assertSessionHas('success');
            $location = ['latitude' => 16.0678, 'longitude' => 108.2208];
            $verify = route('azmedia.intern.attendance.location', $this->application->id);
            $this->postJson($checkin, $location)->assertStatus(422)->assertJsonValidationErrors('attendance');

            Carbon::setTestNow('2026-11-27 23:00:00 UTC');
            $this->get($dashboard)->assertOk()->assertSee($checkin, false);
            $this->postJson($checkin)->assertStatus(422)->assertJsonValidationErrors(['latitude', 'longitude']);
            foreach ([[16.4637, 107.5909], [13.9833, 108.0000]] as [$latitude, $longitude]) {
                $outside = compact('latitude', 'longitude');
                $this->postJson($verify, $outside)->assertStatus(422)->assertJsonValidationErrors('attendance');
                $this->postJson($checkin, $outside)->assertStatus(422)->assertJsonValidationErrors('attendance');
            }
            $this->postJson($verify, $location)->assertNoContent();
            $this->assertSame(0, InternAttendance::where('candidate_id', $this->candidate->id)->count());
            Carbon::setTestNow('2026-11-28 01:10:00 UTC');
            $this->post($checkin, $location)->assertSessionHas('success');
            $this->post($checkin, $location)->assertSessionHas('success');
            $this->assertSame(1, InternAttendance::where('candidate_id', $this->candidate->id)->count());
            $this->get(route('azmedia.portal.attendance', ['date'=>'2026-11-28']))->assertOk()->assertSee('08:10:00')->assertSee('Đúng giờ');

            Carbon::setTestNow('2026-11-29 01:10:01 UTC');
            $this->postJson($checkin, $location)->assertStatus(422)->assertJsonValidationErrors('attendance');
            Carbon::setTestNow('2026-11-30 01:10:01 UTC');
            $this->post($checkin, $location)->assertSessionHas('success');

            Carbon::setTestNow('2026-12-01 03:00:00 UTC');
            $this->get(route('azmedia.portal.attendance'))->assertOk()->assertSee('Chưa điểm danh');
            $this->post($checkin, $location)->assertSessionHas('success');
            Carbon::setTestNow('2026-12-02 03:00:01 UTC');
            $this->postJson($checkin, $location)->assertStatus(422)->assertJsonValidationErrors('attendance');
            $this->get(route('azmedia.portal.attendance', ['date'=>'2026-12-02']))->assertOk()
                ->assertSee('08:10:01')->assertSee('10:00:00')->assertSee('Đi muộn')->assertSee('Vắng');

            Carbon::setTestNow('2026-12-03 01:00:00 UTC');
            $this->post(route('azmedia.portal.candidate.intern-access', $this->application->id), [
                'internship_status' => 'completed', 'permission_mode' => 'default',
            ])->assertSessionHas('success');
            $this->post($checkin, $location)->assertForbidden();

            Carbon::setTestNow('2026-12-04 04:00:00 UTC');
            $history = route('azmedia.portal.attendance.history', $this->candidate->id);
            $detail = route('azmedia.portal.candidate.detail', $this->application->id);
            $this->get($detail)->assertOk()->assertSee($history, false);
            $this->get($history)->assertOk()->assertSee('Ngày nghỉ')->assertSee('08:10:00')->assertSee('02/12/2026')
                ->assertSee('03/12/2026')->assertDontSee('04/12/2026');
            $this->admin->update(['role'=>'mentor']);
            $this->get($history)->assertForbidden();
            $this->admin->update(['role'=>'admin']);
        } finally {
            Carbon::setTestNow();
        }
        $this->post($decision, ['status'=>'rejected'])->assertRedirect();
        $this->get($test)->assertForbidden();
        $this->post($checkin)->assertForbidden();
        $this->assertSame(3, InternAttendance::where('candidate_id', $this->candidate->id)->count());
    }

    public function test_only_invitation_email_grants_access_even_for_legacy_test_sent()
    {
        $this->application->update(['status'=>'test_sent']);
        $this->loginAdmin();
        $mail = route('azmedia.portal.candidate.resend.email', $this->application->id);
        $this->post($mail, ['template_code'=>'applied_received'])->assertSessionHas('success');
        $this->assertFalse($this->application->fresh()->activitiesOpen());
        $this->post($mail, ['template_code'=>'test_invitation'])->assertSessionHas('success');
        $this->assertTrue($this->application->fresh()->activitiesOpen());
        $this->assertDatabaseHas('email_logs', [
            'application_id' => $this->application->id, 'template_code' => 'test_invitation', 'status' => 'sent',
        ]);
        Mail::assertSent(AZMediaEmail::class, 2);
    }

    public function test_interview_is_saved_and_portal_reports_failed_email_delivery()
    {
        $this->loginAdmin();
        Mail::shouldReceive('to')->once()->andThrow(new \Swift_TransportException('SMTP test failure'));
        $detail = route('azmedia.portal.candidate.detail', $this->application->id);

        $this->from($detail)->post(route('azmedia.portal.candidate.interview', $this->application->id), [
            'interview_time' => '2026-12-03T09:00',
            'interview_type' => 'offline',
        ])->assertRedirect($detail)->assertSessionHas('warning')->assertSessionMissing('success');

        $this->assertSame('interviewing', $this->application->fresh()->status);
        $this->assertDatabaseHas('email_logs', [
            'application_id' => $this->application->id, 'template_code' => 'interview_invitation', 'status' => 'failed',
        ]);
        $this->get($detail)->assertOk()->assertSee('Đã lưu lịch phỏng vấn. Gửi thư mời chưa thành công');
    }

    public function test_failed_invitation_keeps_access_closed_and_manual_approval_survives_mail_failure()
    {
        $this->loginAdmin();
        Mail::shouldReceive('to')->twice()->andThrow(new \RuntimeException('QA SMTP failure'));
        $this->post(route('azmedia.portal.candidate.resend.email', $this->application->id), ['template_code'=>'test_invitation'])
            ->assertSessionHas('error');
        $this->assertFalse($this->application->fresh()->activitiesOpen());
        $this->post(route('azmedia.portal.candidate.status', $this->application->id), ['status'=>'screening'])->assertSessionHas('error');
        $this->assertTrue($this->application->fresh()->activitiesOpen());
    }

    public function test_mentor_cannot_approve_and_second_application_keeps_its_own_access()
    {
        $this->admin->update(['role'=>'mentor']);
        $this->loginAdmin();
        $this->post(route('azmedia.portal.candidate.status', $this->application->id), ['status'=>'screening'])->assertForbidden();
        $this->application->update(['status'=>'screening']);
        $this->application->approveActivities(null);
        $second = $this->application->replicate();
        $second->application_code = (string) Str::uuid();
        $second->save();
        $this->loginIntern();
        $this->get(route('azmedia.intern.dashboard', ['application'=>$second->id]))->assertOk()
            ->assertDontSee(route('azmedia.intern.attendance', $second->id), false);
        $this->post(route('azmedia.intern.attendance', $second->id))->assertForbidden();
    }

    public function test_only_admin_can_save_valid_feature_codes_and_revoke_access_in_an_existing_session()
    {
        $settings = route('azmedia.portal.candidate.intern-access', $this->application->id);
        $detail = route('azmedia.portal.candidate.detail', $this->application->id);
        $test = route('azmedia.candidate.test', $this->application->application_code);
        $checkin = route('azmedia.intern.attendance', $this->application->id);
        $data = ['internship_status' => 'active', 'permission_mode' => 'custom', 'intern_permissions' => [Application::ENTRY_TEST]];
        $this->loginIntern();
        $this->post($settings, $data)->assertRedirect(route('azmedia.login'));
        $this->loginAdmin();
        $this->admin->update(['role' => 'mentor']);
        $this->post($settings, $data)->assertForbidden();
        $this->admin->update(['role' => 'admin']);

        $this->get($detail)->assertOk()->assertSee('Phân quyền thực tập')->assertDontSee('Lịch sử điểm danh');
        $this->post($settings, array_replace($data, ['intern_permissions' => [99]]))
            ->assertSessionHasErrorsIn('internAccess', ['intern_permissions.0']);
        $this->post($settings, $data)->assertRedirect($detail . '#intern-access')->assertSessionHas('success');
        $this->assertSame([Application::ENTRY_TEST], $this->application->fresh()->intern_permissions);
        $this->get($test)->assertOk();
        $this->post($checkin)->assertForbidden();
        $this->get(route('azmedia.graduation.index'))->assertForbidden();

        $this->post(route('azmedia.portal.candidate.status', $this->application->id), ['status' => 'screening']);
        $this->post($settings, array_diff_key($data, ['intern_permissions' => true]))->assertSessionHas('success');
        $this->assertSame([], $this->application->fresh()->intern_permissions);
        $this->get($test)->assertForbidden();
        $this->postJson($test . '/autosave', ['fields' => [
            ['name' => 'goal_short', 'value' => 'Should not be saved'],
        ]])->assertForbidden();
        $this->post($test . '/submit')->assertForbidden();
        $this->get($test . '/pdf')->assertForbidden();
        $this->getJson('/api/v1/candidate/test/' . $this->application->application_code)->assertForbidden();
        $this->post($checkin)->assertForbidden();

        $this->post($settings, ['internship_status' => 'automatic', 'permission_mode' => 'default'])->assertSessionHas('success');
        $this->assertNull($this->application->fresh()->intern_permissions);
        $this->get($test)->assertOk();
        $this->get(route('azmedia.intern.dashboard'))->assertSee('Chờ ứng tuyển')->assertDontSee($checkin, false);
    }

    public function test_completed_graduation_is_read_only_and_ended_hides_existing_work()
    {
        $this->loginIntern();
        $this->loginAdmin();
        $settings = route('azmedia.portal.candidate.intern-access', $this->application->id);
        $graduationPage = route('azmedia.graduation.index');
        $data = [
            'internship_status' => 'active', 'permission_mode' => 'custom',
            'intern_permissions' => [Application::GRADUATION, Application::ATTENDANCE],
        ];
        $this->post($settings, $data)->assertSessionHas('success');
        $this->get($graduationPage)->assertOk();
        $graduation = $this->application->graduation()->firstOrFail();
        $checklist = route('azmedia.graduation.update');
        $checklistData = ['graduation_code' => $graduation->graduation_code, 'survey_1_completed' => 1];
        $this->post($checklist, $checklistData)->assertSessionHas('success');

        $this->post($settings, array_replace($data, ['intern_permissions' => [Application::ATTENDANCE]]))->assertSessionHas('success');
        $this->get($graduationPage)->assertForbidden();
        $this->post($checklist, $checklistData)->assertForbidden();

        $this->post($settings, array_replace($data, ['internship_status' => 'completed']))->assertSessionHas('success');
        $this->get($graduationPage)->assertOk()->assertSee('Các thao tác cập nhật đã khóa');
        $this->post($checklist, $checklistData)->assertForbidden();
        $this->post(route('azmedia.intern.attendance', $this->application->id))->assertForbidden();

        $this->post($settings, array_replace($data, ['internship_status' => 'ended']))->assertSessionHas('success');
        $this->get($graduationPage)->assertForbidden();
        $this->get(route('azmedia.intern.dashboard'))->assertOk()->assertSee('Kết thúc')->assertDontSee($graduation->graduation_code);
    }
}
