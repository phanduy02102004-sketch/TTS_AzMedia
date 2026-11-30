<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use App\Mail\AZMediaEmail;
use App\Models\InternshipPosition;
use App\Models\Candidate;
use App\Models\Application;
use App\Models\InternGraduation;
use Database\Seeders\InternshipPositionSeeder;

class AZMediaCareersController extends Controller
{
    public function reviews()
    {
        $graduations = InternGraduation::where(function ($query) {
            foreach (['personal', 'group'] as $type) {
                $query->orWhere(function ($query) use ($type) {
                    $query->where($type . '_video_public', true)->where($type . '_video_consent', true)
                        ->where($type . '_video_submitted', true)->whereNotNull($type . '_video_link');
                });
            }
        })->orderByDesc('updated_at')->paginate(12);
        return view('azmedia.careers.reviews', compact('graduations'));
    }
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

        // Thống kê nhanh
        $stats = [
            'total_open' => InternshipPosition::where('status', 'open')->count(),
            'total_applied' => Application::count(),
            'total_offered' => Application::where('status', 'offered')->count(),
            'partner_enterprises' => '300+',
            'trained_students' => '1000+',
        ];

        $candidate = $this->authenticatedCandidate(request());
        $careerCatalog = config('career_catalog');

        return view('azmedia.careers.index', compact('positions', 'stats', 'candidate', 'careerCatalog'));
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

        $candidate = $this->authenticatedCandidate(request());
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
        $authenticatedCandidate = $this->authenticatedCandidate($request);
        if ($existingCandidate && (!$authenticatedCandidate || $existingCandidate->id !== $authenticatedCandidate->id)) {
            return back()->withInput($request->except('cv_file'))->withErrors(['email' => 'Email này đã có hồ sơ. Vui lòng đăng nhập trước khi ứng tuyển; nếu chưa có mật khẩu, hãy dùng liên kết kích hoạt trong email xác nhận.']);
        }
        if ($authenticatedCandidate && (!$existingCandidate || $existingCandidate->id !== $authenticatedCandidate->id)) {
            return back()->withInput($request->except('cv_file'))->withErrors(['email' => 'Vui lòng sử dụng email của tài khoản đang đăng nhập.']);
        }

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
                    'track_url' => route('azmedia.candidate.track', ['code' => $recentApp->application_code]),
                ]);
            }
            return redirect()->route('azmedia.candidate.track', ['code' => $recentApp->application_code])
                ->with('success', 'Cảm ơn bạn đã ứng tuyển công ty chúng tôi. Chúng tôi sẽ liên hệ lại với bạn trong thời gian sớm nhất.');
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

        $mailSent = $this->sendApplicationConfirmation($application, $candidate, $position);
        $trackUrl = route('azmedia.candidate.track', ['code' => $appCode]);
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã ứng tuyển công ty chúng tôi. Chúng tôi sẽ liên hệ lại với bạn trong thời gian sớm nhất.',
                'application_code' => $appCode,
                'track_url' => $trackUrl,
                'email_sent' => $mailSent,
            ]);
        }

        return redirect()->route('azmedia.candidate.track', ['code' => $appCode])
            ->with($mailSent ? 'success' : 'warning', $mailSent ? 'Cảm ơn bạn đã ứng tuyển. Mã hồ sơ đã được gửi qua email.' : 'Đã nhận hồ sơ nhưng chưa gửi được email. Vui lòng lưu mã hồ sơ trên trang này.');
    }

    private function authenticatedCandidate(Request $request)
    {
        $id = $request->session()->get('intern_authenticated_id');
        return $id && (int) $id === (int) $request->session()->get('intern_user.id')
            ? Candidate::whereKey($id)->where('status', 'active')->first() : null;
    }

    private function sendApplicationConfirmation(Application $application, Candidate $candidate, InternshipPosition $position): bool
    {
        $trackUrl = route('azmedia.candidate.track', ['code' => $application->application_code]);
        $body = '<p>Cảm ơn bạn đã ứng tuyển vị trí ' . e($position->title) . ' tại AZ Media.</p>'
            . '<p>Mã hồ sơ của bạn: <strong>' . e($application->application_code) . '</strong>.</p>'
            . '<p><a href="' . e($trackUrl) . '">Tra cứu hồ sơ</a></p>';
        if (!$candidate->password) {
            $activationUrl = URL::temporarySignedRoute('azmedia.intern.activate', now()->addDays(7), ['application' => $application->id]);
            $body .= '<p><a href="' . e($activationUrl) . '">Tạo mật khẩu và hoàn tất tài khoản</a> (liên kết có hiệu lực 7 ngày).</p>';
        }
        try {
            Mail::to($candidate->email, $candidate->name)->send(new AZMediaEmail('AZ Media đã nhận hồ sơ ứng tuyển', $body, $candidate->name));
            return true;
        } catch (\Throwable $e) {
            Log::error('Không gửi được email xác nhận ứng tuyển', ['application_id' => $application->id, 'error' => $e->getMessage()]);
            return false;
        }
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
