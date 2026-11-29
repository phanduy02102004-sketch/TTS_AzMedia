<?php

namespace App\Http\Controllers\AZMedia;

use App\Actions\AttendanceSchedule;
use App\Actions\DaNangAttendanceArea;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\InternAttendance;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InternAttendanceController extends Controller
{
    public function store(Request $request, $id)
    {
        $candidateId = $request->session()->get('intern_authenticated_id');
        $dashboard = redirect()->route('azmedia.intern.dashboard', ['application' => $id]);
        try {
            $attendance = DB::transaction(function () use ($request, $candidateId, $id) {
                // Two tabs may select different applications for the same person.
                Candidate::whereKey($candidateId)->lockForUpdate()->firstOrFail();
                $application = Application::where('candidate_id', $candidateId)->lockForUpdate()->findOrFail($id);
                abort_unless($application->attendanceEligible(), 403);
                $now = AttendanceSchedule::now();
                $day = ['candidate_id' => $candidateId, 'work_date' => $now->toDateString()];
                $existing = InternAttendance::where($day)->first();
                if ($existing) {
                    return $existing;
                }

                $this->validateCheckIn($request, $now);

                return InternAttendance::create($day + [
                    'application_id' => $id,
                    'checked_in_at' => $now->timezone(config('app.timezone')),
                ]);
            }, 3);
        } catch (ValidationException $error) {
            if ($request->expectsJson()) {
                throw $error;
            }
            return $dashboard->withErrors($error->errors());
        }

        return $dashboard->with('success',
            $attendance->wasRecentlyCreated ? 'Đã ghi nhận điểm danh hôm nay.' : 'Bạn đã điểm danh hôm nay.');
    }

    public function verifyLocation(Request $request, $id)
    {
        $candidateId = $request->session()->get('intern_authenticated_id');
        $application = Application::where('candidate_id', $candidateId)->findOrFail($id);
        abort_unless($application->attendanceEligible(), 403);
        $this->validateCheckIn($request, AttendanceSchedule::now());

        return response()->noContent();
    }

    private function validateCheckIn(Request $request, CarbonImmutable $now)
    {
        $window = AttendanceSchedule::window($now);
        $message = [
            'early' => 'Chưa đến giờ điểm danh. Vui lòng quay lại từ 06:00.',
            'absent' => 'Đã quá hạn điểm danh lúc 10:00. Hôm nay được tính vắng.',
            'off' => 'Chủ Nhật là ngày nghỉ điểm danh.',
        ][$window] ?? null;
        if ($message) {
            throw ValidationException::withMessages(['attendance' => $message]);
        }

        $location = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'latitude.*' => 'Không đọc được tọa độ. Vui lòng kiểm tra lại vị trí.',
            'longitude.*' => 'Không đọc được tọa độ. Vui lòng kiểm tra lại vị trí.',
        ]);
        if (!DaNangAttendanceArea::contains((float) $location['latitude'], (float) $location['longitude'])) {
            throw ValidationException::withMessages([
                'attendance' => 'Yêu cầu không được chấp thuận. Bạn đang ở ngoài khu vực Đà Nẵng.',
            ]);
        }
    }

    public function index(Request $request)
    {
        $request->validate(['date' => 'nullable|date_format:Y-m-d']);
        $now = AttendanceSchedule::now();
        $date = $request->input('date') ?: $now->toDateString();
        $monday = CarbonImmutable::parse($date, AttendanceSchedule::TIMEZONE)->startOfWeek();
        $days = collect(range(0, 5))->map(fn ($offset) => $monday->addDays($offset));
        $saturday = $days->last();
        $dates = [$monday->toDateString(), $saturday->toDateString()];
        $periods = fn ($query) => $query
            ->where('started_at', '<=', AttendanceSchedule::closingTime($saturday)->timezone(config('app.timezone')))
            ->where(fn ($query) => $query->whereNull('ended_at')->orWhere('ended_at', '>', AttendanceSchedule::closingTime($monday)->timezone(config('app.timezone'))));
        $attendances = fn ($query) => $query->whereBetween('work_date', $dates);

        $candidates = Candidate::where(fn ($query) => $query
                ->whereHas('attendancePeriods', $periods)->orWhereHas('attendances', $attendances))
            ->with(['attendancePeriods' => $periods, 'attendances' => $attendances])
            ->orderBy('name')->orderBy('id')->paginate(30)->appends(['date' => $date]);
        $rows = $candidates->getCollection()->mapWithKeys(function ($candidate) use ($days, $now) {
            $records = $candidate->attendances->keyBy('work_date');
            return [$candidate->id => $days->map(fn ($day) => AttendanceSchedule::reportDay(
                $day, $now, $candidate->attendancePeriods, $records->get($day->toDateString())
            ))];
        });

        return view('azmedia.portal.attendance', compact('date', 'days', 'candidates', 'rows') + ['user' => session('portal_user')]);
    }

    public function show($id)
    {
        $candidate = Candidate::with('attendancePeriods')->where(fn ($query) => $query
            ->has('attendancePeriods')->orHas('attendances'))->findOrFail($id);
        $periods = $candidate->attendancePeriods;
        $now = AttendanceSchedule::now();
        $firstRecord = $candidate->attendances()->min('work_date');
        $lastRecord = $candidate->attendances()->max('work_date');
        $firstPeriod = optional($periods->sortBy('started_at')->first())->started_at;
        $lastPeriod = $periods->contains(fn ($period) => $period->ended_at === null) ? $now : $periods->max('ended_at');
        $firstDate = collect([$firstRecord, $firstPeriod ? $firstPeriod->copy()->timezone(AttendanceSchedule::TIMEZONE)->toDateString() : null])->filter()->min();
        $lastDate = collect([$lastRecord, $lastPeriod ? $lastPeriod->copy()->timezone(AttendanceSchedule::TIMEZONE)->toDateString() : null])->filter()->max();
        $start = CarbonImmutable::parse($firstDate, AttendanceSchedule::TIMEZONE);
        $end = CarbonImmutable::parse($lastDate, AttendanceSchedule::TIMEZONE);
        $total = $start->diffInDays($end) + 1;
        $perPage = 30;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $remaining = max(0, min($perPage, $total - ($page - 1) * $perPage));
        $dates = collect();
        if ($remaining) {
            $pageEnd = $end->subDays(($page - 1) * $perPage);
            $dates = collect(range(0, $remaining - 1))->map(fn ($offset) => $pageEnd->subDays($offset));
        }

        $records = $candidate->attendances()->whereIn('work_date', $dates->map->toDateString())
            ->with('application')->get()->keyBy('work_date');
        $rows = $dates->map(function ($day) use ($records, $now, $periods) {
            $record = $records->get($day->toDateString());
            return AttendanceSchedule::reportDay($day, $now, $periods, $record) + ['date' => $day, 'record' => $record];
        });
        $history = new LengthAwarePaginator($rows, $total, $perPage, $page, ['path' => request()->url()]);

        return view('azmedia.portal.attendance_history', compact('candidate', 'history', 'start', 'end') + ['user' => session('portal_user')]);
    }
}
