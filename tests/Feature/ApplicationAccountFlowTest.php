<?php

namespace Tests\Feature;

use App\Mail\AZMediaEmail;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\InternshipPosition;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApplicationAccountFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_application_email_and_verified_activation()
    {
        Mail::fake();
        $position = InternshipPosition::create(['title' => 'Tester', 'slug' => (string) Str::uuid(), 'department' => 'QA']);
        $email = Str::uuid().'@example.test';
        $phone = '09'.random_int(10000000, 99999999);
        $dir = sys_get_temp_dir().'/az-flow-'.Str::uuid();
        mkdir($dir);
        $this->app->bind('path.public', fn () => $dir);
        try {
            $this->post(route('azmedia.apply.submit'), [
                'position_id' => $position->id, 'name' => 'Candidate Test', 'email' => $email, 'phone' => $phone,
                'birth_date' => '2000-01-01', 'university' => 'School', 'major' => 'IT',
                'working_shift' => 'morning', 'cv_file' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\n%%EOF"),
            ])->assertSessionHasNoErrors();
            $candidate = Candidate::where('email', $email)->firstOrFail();
            $application = $candidate->applications()->firstOrFail();
            Mail::assertSent(AZMediaEmail::class, fn ($mail) => str_contains($mail->bodyHtml, $application->application_code) && str_contains($mail->bodyHtml, 'intern/activate'));
            $registration = ['name' => 'Candidate Test', 'email' => $email, 'phone' => $phone, 'birth_date' => '2000-01-01', 'password' => 'password1', 'password_confirmation' => 'password1'];
            $this->post(route('azmedia.intern.register.submit'), $registration)->assertSessionHasErrors('email');
            $this->get(route('azmedia.intern.activate', ['application' => $application->id]))->assertForbidden();
            $url = URL::temporarySignedRoute('azmedia.intern.activate', now()->addHour(), ['application' => $application->id]);
            $this->get($url)->assertRedirect();
            $this->post(route('azmedia.intern.register.submit'), $registration)->assertSessionHas('intern_authenticated_id', $candidate->id);
            $this->assertSame($candidate->id, $application->fresh()->candidate_id);
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($dir);
        }
    }

    public function test_existing_account_cannot_be_modified_by_an_anonymous_application()
    {
        $candidate = Candidate::create(['name' => 'Original', 'email' => Str::uuid().'@example.test', 'phone' => '09'.random_int(10000000, 99999999), 'university' => 'School', 'major' => 'IT', 'password' => bcrypt('password1')]);
        $this->post(route('azmedia.apply.submit'), ['email' => $candidate->email, 'name' => 'Other'])->assertSessionHasErrors('email');
        $this->assertSame('Original', $candidate->fresh()->name);
        $this->postJson('/api/v1/apply', ['email' => $candidate->email])->assertStatus(422);
    }

    public function test_authenticated_candidate_sees_saved_details_on_job_page()
    {
        $candidate = Candidate::create(['name' => 'Saved Applicant', 'email' => Str::uuid().'@example.test', 'phone' => '09'.random_int(10000000, 99999999), 'university' => 'Saved School', 'major' => 'IT', 'password' => bcrypt('password1')]);
        $position = InternshipPosition::create(['title' => 'Tester', 'slug' => (string) Str::uuid(), 'department' => 'QA']);
        $this->withSession(['intern_authenticated_id' => $candidate->id, 'intern_user' => ['id' => $candidate->id]])
            ->get(route('azmedia.job.detail', $position->slug))->assertOk()->assertSee('Saved Applicant')->assertSee('Saved School');
    }
}
