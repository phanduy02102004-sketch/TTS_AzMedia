<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\InternshipPosition;
use App\Models\Candidate;
use App\Models\Application;
use Database\Seeders\InternshipPositionSeeder;

class AZMediaCareersController extends Controller
{
    /**
     * Trang chủ tuyển dụng AZ Media (Careers Landing Page)
     */
    public function index(Request $request)
    {
        if (!InternshipPosition::exists()) {
            app(InternshipPositionSeeder::class)->run();
        }

        $query = InternshipPosition::where('status', 'open');

        // Bộ lọc chuyên ngành / phòng ban
        if ($request->filled('category') && $request->category !== 'all') {
            $query->forCategory($request->category);
        }

        // Bộ lọc hình thức (part_time, full_time)
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Bộ lọc địa điểm
        if ($request->filled('location') && $request->location !== 'all') {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $positions = $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc')->get();
        $fields = config('internships.fields');
        $positionsByField = collect($fields)->map(function ($field) use ($positions) {
            return [
                'name' => $field['name'],
                'specialties' => $field['specialties'],
                'positions' => $positions->filter(
                    fn ($position) => array_key_exists($position->category, $field['specialties'])
                ),
            ];
        });
        $knownSpecialties = collect($fields)->flatMap(fn ($field) => array_keys($field['specialties']));
        $otherPositions = $positions->reject(fn ($position) => $knownSpecialties->contains($position->category));
        if ($otherPositions->isNotEmpty()) {
            $positionsByField->put('other', [
                'name' => 'Khác',
                'specialties' => [],
                'positions' => $otherPositions,
            ]);
        }

        // Thống kê nhanh
        $stats = [
            'total_open' => InternshipPosition::where('status', 'open')->count(),
            'total_applied' => Application::count(),
            'total_offered' => Application::where('status', 'offered')->count(),
            'partner_enterprises' => '300+',
            'trained_students' => '1000+',
        ];

        $internUser = session('intern_user');
        $candidate = !empty($internUser['id']) ? Candidate::find($internUser['id']) : null;
        $careerCatalog = config('career_catalog');

        return view('azmedia.careers.index', compact('positions', 'positionsByField', 'stats', 'candidate', 'careerCatalog'));
    }

    /**
     * Chi tiết vị trí tuyển dụng (Job Detail)
     */
    public function jobDetail($slug)
    {
        $position = InternshipPosition::where('slug', $slug)->firstOrFail();
        $position->increment('views_count');

        // Các vị trí liên quan khác
        $relatedPositions = InternshipPosition::where('id', '!=', $position->id)
            ->where('status', 'open')
            ->limit(3)
            ->get();

        $internUser = session('intern_user');
        $candidate = !empty($internUser['id']) ? Candidate::find($internUser['id']) : null;
        $careerCatalog = config('career_catalog');

        return view('azmedia.careers.detail', compact('position', 'relatedPositions', 'candidate', 'careerCatalog'));
    }

    /**
     * Nộp đơn nhanh (Quick Apply)
     */
    public function submitApply(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'phone' => preg_replace('/[\s.-]+/', '', trim((string) $request->input('phone', ''))),
        ]);

        $existingCandidate = Candidate::where('email', $request->input('email'))->first();

        $request->validate([
            'position_id' => 'required',
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('candidates', 'email')->ignore(optional($existingCandidate)->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('candidates', 'phone')->ignore(optional($existingCandidate)->id)],
            'birth_date' => 'required|date|before_or_equal:today',
            'university' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'working_shift' => 'required|string',
            'cv_file' => 'required|file|mimes:pdf|max:5120', // Tối đa 5MB, định dạng PDF
        ], [
            'name.required' => 'Vui lòng nhập họ và tên của bạn.',
            'email.required' => 'Vui lòng cung cấp email liên hệ chính xác.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'birth_date.required' => 'Vui lòng nhập ngày tháng năm sinh.',
            'birth_date.date' => 'Ngày tháng năm sinh không hợp lệ.',
            'birth_date.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
            'university.required' => 'Vui lòng chọn hoặc nhập trường Đại học / Cao đẳng của bạn.',
            'major.required' => 'Vui lòng nhập ngành học của bạn.',
            'cv_file.required' => 'Vui lòng tải lên file CV định dạng PDF.',
            'cv_file.mimes' => 'Hệ thống chỉ chấp nhận file CV định dạng PDF theo chuẩn tuyển dụng.',
            'cv_file.max' => 'Dung lượng file CV không được vượt quá 5MB.',
        ]);

        if ($request->position_id === 'other') {
            $customTitle = trim($request->input('custom_position_title', ''));
            if (empty($customTitle)) {
                $customTitle = 'Thực tập sinh (Vị trí tự đề xuất)';
            }
            $position = InternshipPosition::firstOrCreate(
                ['title' => $customTitle],
                [
                    'slug' => Str::slug($customTitle) . '-' . Str::random(4),
                    'department' => 'Tổng hợp / Đa ngành',
                    'category' => 'general',
                    'location' => '84 Nguyễn Hữu Dật, Hải Châu, Đà Nẵng',
                    'type' => 'part_time',
                    'quantity' => 5,
                    'stipend' => 'Thỏa thuận theo năng lực + Hỗ trợ dấu mộc',
                    'summary' => 'Vị trí thực tập do ứng viên tự đề xuất và đăng ký nguyện vọng.',
                    'description' => 'Vị trí thực tập do ứng viên tự đề xuất nguyện vọng và định hướng chuyên môn tại AZ Media.',
                    'requirements' => 'Nhiệt huyết, tinh thần học hỏi cao, cam kết hoàn thành tốt công việc được giao.',
                    'benefits' => 'Được hướng dẫn bởi Mentor Lê Đình Quang, hỗ trợ tài liệu & cấp dấu mộc thực tập chuẩn chỉ.',
                    'status' => 'open',
                ]
            );
        } else {
            $position = InternshipPosition::findOrFail($request->position_id);
        }

        // Lưu hoặc cập nhật thông tin ứng viên
        $candidate = Candidate::updateOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'university' => $request->university,
                'major' => $request->major,
                'class_name' => $request->class_name,
                'academic_year' => $request->academic_year ?? 'Năm 3',
                'gpa' => $request->gpa ?? null,
                'github_url' => $request->github_url ?? null,
                'portfolio_url' => $request->portfolio_url ?? null,
                'working_shift' => $request->working_shift,
                'address' => $request->address ?? 'Đà Nẵng',
            ]
        );

        // Chống gửi trùng lặp nếu người dùng click đúp gửi đơn nhiều lần liên tiếp
        $recentApp = Application::where('candidate_id', $candidate->id)
            ->where('position_id', $position->id)
            ->where('created_at', '>=', now()->subSeconds(30))
            ->first();

        if ($recentApp) {
            $this->rememberRegistrationDetails($request);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cảm ơn bạn đã ứng tuyển công ty chúng tôi. Chúng tôi sẽ liên hệ lại với bạn trong thời gian sớm nhất.',
                    'application_code' => $recentApp->application_code,
                    'success_url' => route('azmedia.apply.success'),
                ]);
            }
            return redirect()->route('azmedia.apply.success')->with('application_submitted', true);
        }

        // Xử lý upload file CV an toàn
        $file = $request->file('cv_file');
        $safeName = 'CV_' . Str::slug($candidate->name, '_') . '_' . time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('uploads/cvs');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        $file->move($destinationPath, $safeName);
        $cvPath = 'uploads/cvs/' . $safeName;

        // Sinh mã hồ sơ chuẩn: AZ-2026-XXXX
        $appCode = 'AZ-2026-' . strtoupper(Str::random(4));
        while (Application::where('application_code', $appCode)->exists()) {
            $appCode = 'AZ-2026-' . strtoupper(Str::random(4));
        }

        $application = Application::create([
            'candidate_id' => $candidate->id,
            'position_id' => $position->id,
            'application_code' => $appCode,
            'cv_path' => $cvPath,
            'cv_filename' => $file->getClientOriginalName(),
            'cover_letter' => $request->cover_letter ?? null,
            'status' => 'applied',
            'stage_step' => 1,
        ]);

        $mailSent = app(\App\Services\ApplicationNotificationService::class)->send($application);

        $this->rememberRegistrationDetails($request);

        $message = $mailSent ? 'Đã nhận hồ sơ. Vui lòng kiểm tra email để xem thông tin đăng nhập.' : 'Đã nhận hồ sơ nhưng chưa gửi được email. Vui lòng liên hệ bộ phận tuyển dụng để được hỗ trợ.';
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'application_code' => $appCode,
                'success_url' => route('azmedia.apply.success'),
            ]);
        }

        return redirect()->route('azmedia.apply.success')->with('application_submitted', true)->with('application_message', $message);
    }

    private function rememberRegistrationDetails(Request $request): void
    {
        // Reuse only the values this browser submitted with its own CV.
        $request->session()->put('intern_application_prefill', [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'birth_date' => \Illuminate\Support\Carbon::parse($request->input('birth_date'))->toDateString(),
            'phone' => $request->input('phone'),
            'expires_at' => now()->addHours(2)->timestamp,
        ]);
    }
}
