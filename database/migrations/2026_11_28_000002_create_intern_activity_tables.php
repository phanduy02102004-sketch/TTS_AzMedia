<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateInternActivityTables extends Migration
{
    public function up()
    {
        // SQL imports already include portal roles; fresh installations use the original admins migration.
        if (!Schema::hasColumn('admins', 'role')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('role')->default('staff');
            });
        }
        if (!Schema::hasColumn('admins', 'status')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('status')->default('active');
            });
        }
        Schema::create('application_access_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained()->onDelete('restrict');
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->timestamp('granted_at');
        });

        // An existing offer records acceptance. Historical test invitations were also sent automatically.
        DB::table('applications')->where('status', 'offered')->orderBy('id')->chunkById(500, function ($rows) {
            $grants = [];
            foreach ($rows as $row) {
                $grants[] = ['application_id' => $row->id, 'granted_at' => $row->updated_at ?? now()];
            }
            DB::table('application_access_grants')->insert($grants);
        });

        Schema::create('intern_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('restrict');
            $table->foreignId('candidate_id')->constrained()->onDelete('restrict');
            $table->date('work_date')->index();
            $table->timestamp('checked_in_at');
            $table->unique(['candidate_id', 'work_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('intern_attendances');
        Schema::dropIfExists('application_access_grants');
    }
}
