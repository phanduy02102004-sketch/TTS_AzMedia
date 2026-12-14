<?php

namespace Tests\Feature;

use App\Mail\AZMediaEmail;
use App\Models\Application;
use App\Models\Candidate;
use App\Services\ApplicationNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApplicationConfirmationMailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('candidates', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email'); $table->string('status');
            $table->string('password')->nullable(); $table->timestamps();
        });
        Schema::create('internship_positions', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->timestamps();
        });
        Schema::create('applications', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('candidate_id'); $table->unsignedBigInteger('position_id');
            $table->string('application_code'); $table->timestamps();
        });
        Schema::create('admins', function (Blueprint $table) {
            $table->id(); $table->string('status'); $table->boolean('notify_applications');
        });
        DB::table('internship_positions')->insert(['id' => 1, 'title' => 'Thực tập']);
        Mail::fake();
    }

    public function test_new_account_receives_a_working_password(): void
    {
        $candidate = Candidate::create(['name' => 'Test', 'email' => 'person@example.com', 'status' => 'active']);
        DB::table('applications')->insert(['id' => 1, 'candidate_id' => $candidate->id, 'position_id' => 1, 'application_code' => 'AZ-TEST']);
        $application = Application::findOrFail(1);
        $this->assertTrue(app(ApplicationNotificationService::class)->send($application));
        Mail::assertSent(AZMediaEmail::class, function ($mail) use ($candidate) {
            preg_match('/<strong>([^<]+)<\/strong>/', $mail->bodyHtml, $matches);
            return isset($matches[1]) && Hash::check($matches[1], $candidate->fresh()->password);
        });
    }

    public function test_existing_password_is_not_replaced_or_emailed(): void
    {
        $hash = Hash::make('existing-password');
        $candidate = Candidate::create(['name' => 'Test', 'email' => 'person@example.com', 'status' => 'active', 'password' => $hash]);
        DB::table('applications')->insert(['id' => 1, 'candidate_id' => $candidate->id, 'position_id' => 1, 'application_code' => 'AZ-TEST']);
        $application = Application::findOrFail(1);
        $this->assertTrue(app(ApplicationNotificationService::class)->send($application));
        $this->assertSame($hash, $candidate->fresh()->password);
        Mail::assertSent(AZMediaEmail::class, function ($mail) { return strpos($mail->bodyHtml, '<strong>') === false; });
    }
}
