<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\InternGraduation;
use App\Models\Application;
use App\Models\Candidate;
use Carbon\Carbon;

class InternGraduationController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            return DB::transaction(fn () => $next($request));
        })->only(['bookAppointment', 'submitReferral', 'updateChecklist', 'submitExitTest', 'confirmCompletion']);
    }

    /**
     * Dữ liệu cấu hình các kênh và liên kết chuẩn đầu ra của AZ Media
     */
    protected function getGraduationConfig()
    {
        return [
            // Mục 1: Khảo sát
            'survey_intro_link' => 'https://azmedia.com.vn/gioi-thieu/',
            'survey_link_1' => 'https://forms.gle/AveuvfcHsWLKhv1a8',
            'survey_link_2' => 'https://forms.gle/xDUSsv812EEJyqz78',
            'survey_proof_folder' => 'https://drive.google.com/drive/folders/1i1zZx97wSwZAsF5KRon3sexZABi8MtWB?usp=sharing',

            // Mục 2: Nộp báo cáo (4 bước)
            'report_step1_form' => 'https://forms.gle/NEw72ytvjGcCzuK56',
            'report_step1_deadline' => '15/07/2026',
            'report_step2_form' => 'https://forms.gle/fVAGvaDXkRxZwnh66',

            // Mục 3: Video, File Word và Đánh giá
            'video_proof_folder' => 'https://drive.google.com/drive/folders/1CmC8pLlrGXUkQBOdEPqP0wdKLb3Mqttd?usp=sharing',
            'review_proof_folder' => 'https://drive.google.com/drive/u/0/folders/18ez5f7HG4bjdOuePrH2uYqViip4rhkHA',
            
            // 5 kênh đánh giá công ty
            'review_channels' => [
                'map1' => [
                    'name' => 'Công Ty AZ Media – Chiến Thắng Bằng Tốc Độ',
                    'type' => 'Google Maps',
                    'icon' => 'fa-solid fa-map-location-dot',
                    'color' => 'text-emerald-600 bg-emerald-50 border-emerald-200',
                    'link' => 'https://maps.app.goo.gl/AcbW5QnZm6ehsXXq6?g_st=ipc',
                    'desc' => '127 Lê Trọng Tấn, Hòa Phát, Cẩm Lệ, Đà Nẵng'
                ],
                'map2' => [
                    'name' => 'Văn Phòng AZ Media',
                    'type' => 'Google Maps',
                    'icon' => 'fa-solid fa-location-dot',
                    'color' => 'text-blue-600 bg-blue-50 border-blue-200',
                    'link' => 'https://maps.app.goo.gl/2DjxdNDeyExVus8f8?g_st=ipc',
                    'desc' => 'Văn phòng đào tạo & thực tập sinh AZ Media'
                ],
                'page_homes' => [
                    'name' => 'Công ty Bất Động Sản AZ HOMES',
                    'type' => 'Fanpage Facebook',
                    'icon' => 'fa-brands fa-facebook',
                    'color' => 'text-indigo-600 bg-indigo-50 border-indigo-200',
                    'link' => 'https://www.facebook.com/congtyazhome?mibextid=wwXIfr&rdid=QOYvzWwLd6NMm1mt&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1JY6ar1QaG%2F%3Fmibextid%3DwwXIfr',
                    'desc' => 'Hệ thống đối tác & kết nối việc làm sinh viên'
                ],
                'page_media' => [
                    'name' => 'Công ty AZ MEDIA (Official)',
                    'type' => 'Fanpage Facebook',
                    'icon' => 'fa-brands fa-facebook',
                    'color' => 'text-sky-600 bg-sky-50 border-sky-200',
                    'link' => 'https://www.facebook.com/share/1FYsAoW1J8/?mibextid=wwXIfr',
                    'desc' => 'Trang truyền thông chính thức AZ Media'
                ],
                'page_hr' => [
                    'name' => 'AZ Media HR - Tuyển Dụng',
                    'type' => 'Fanpage Facebook',
                    'icon' => 'fa-brands fa-facebook',
                    'color' => 'text-orange-600 bg-orange-50 border-orange-200',
                    'link' => 'https://www.facebook.com/share/1FYsAoW1J8/?mibextid=wwXIfr',
                    'desc' => 'Kênh việc làm & phát triển thực tập sinh'
                ],
            ]
        ];
    }

    /**
     * Trang chủ Chuẩn Đầu Ra TTS dành cho ứng viên / thực tập sinh
     */
    public function index(Request $request)
    {
        // Yêu cầu Đăng nhập tài khoản Thực tập sinh để sử dụng Chuẩn đầu ra
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login', [
                'redirect' => $request->fullUrl(),
                'code' => $request->get('code') ?? $request->get('keyword') ?? ''
            ])->with('warning', 'Theo quy định AZ Media: Chuẩn đầu ra yêu cầu Đăng nhập tài khoản Thực tập sinh (đã được công ty tiếp nhận) để nộp báo cáo và ký duyệt mộc!');
        }

        $config = $this->getGraduationConfig();
        $sessionUser = Session::get('intern_user');
        $candidate = Candidate::with(['applications.position', 'graduations'])->find($sessionUser['id']);
        $exitTestQuestions = array_map(function ($question) {
            unset($question['correct_option']);
            return $question;
        }, $this->getExitTestQuestionBank());

        $graduation = null;
        $application = null;
        $keyword = trim($request->get('code') ?? $request->get('keyword') ?? '');

        abort_unless($candidate, 403);
        $selected = session('intern_user.application_id');
        $application = $candidate->applications->firstWhere('id', $selected) ?? $candidate->applications->sortByDesc('id')->first();
        $graduation = $application ? $application->graduation : $candidate->graduations()->whereNull('application_id')->latest()->first();
        abort_unless($application ? $application->allowsInternFeature(Application::GRADUATION) : $graduation, 403);
        $readOnly = $application && !$application->allowsInternFeature(Application::GRADUATION, true);
        if (!$graduation) {
            abort_if($readOnly, 403);
            $graduation = DB::transaction(function () use ($application, $candidate) {
                $application = Application::lockForUpdate()->findOrFail($application->id);
                abort_unless($application->allowsInternFeature(Application::GRADUATION, true), 403);
                return $application->graduation()->firstOrCreate([], [
                    'graduation_code' => 'CDR-' . now()->year . '-' . Str::upper(Str::random(10)),
                    'candidate_id' => $candidate->id,
                    'student_name' => $candidate->name,
                    'student_code' => $candidate->student_code ?: 'TTS-' . $candidate->id,
                    'email' => $candidate->email,
                    'phone' => $candidate->phone,
                    'school' => $candidate->university,
                    'major' => $candidate->major,
                    'intern_position' => optional($application->position)->title,
                    'status' => 'in_progress',
                ]);
            });
        }

        $sections = ['appointment' => 'section-appointment', 'referral' => 'section-referral'];
        $section = $request->query('section');
        if (is_string($section) && isset($sections[$section])) {
            return redirect()->to(route('azmedia.graduation.index', $request->except('section')) . '#' . $sections[$section]);
        }

        return view('azmedia.graduation.index', compact('config', 'keyword', 'graduation', 'application', 'candidate', 'exitTestQuestions', 'readOnly'));
    }

    /**
     * Tra cứu hồ sơ chuẩn đầu ra
     */
    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:100',
        ], [
            'keyword.required' => 'Vui lòng nhập Mã TTS, Mã hồ sơ tuyển dụng, Email hoặc Mã sinh viên.',
        ]);

        return redirect()->route('azmedia.graduation.index', ['code' => trim($request->keyword)]);
    }

    /**
     * Khởi tạo hồ sơ chuẩn đầu ra mới nếu sinh viên tự đăng ký trực tiếp
     */
    public function register(Request $request)
    {
        return redirect()->route('azmedia.graduation.index');
    }

    /**
     * Xử lý Bước 3: Đặt lịch hẹn đã nộp bài trên Cổng AZ SUPPORT (Mô phỏng chuẩn ảnh 1 & 2)
     */
    public function bookAppointment(Request $request)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Vui lòng đăng nhập tài khoản thực tập sinh để đặt lịch hẹn.');
        }

        $request->validate([
            'graduation_code' => 'required|string',
            'appointment_name' => 'required|string|max:150',
            'appointment_phone' => 'required|string|max:20',
            'appointment_email' => 'required|email|max:150',
            'appointment_date' => 'required|string|max:50',
            'appointment_time' => 'required|string|max:50',
            'appointment_team' => 'nullable|string|max:100',
            'appointment_service' => 'nullable|string|max:100',
        ], [
            'appointment_name.required' => 'Vui lòng nhập Tên người nộp báo cáo.',
            'appointment_phone.required' => 'Vui lòng nhập số điện thoại người nộp.',
            'appointment_email.required' => 'Vui lòng nhập email người nộp.',
            'appointment_date.required' => 'Vui lòng chọn ngày nộp báo cáo.',
            'appointment_time.required' => 'Vui lòng chọn giờ hẹn.',
        ]);

        $graduation = $this->findInternGraduation($request->graduation_code);
        if ($graduation->completion_confirmed_at) {
            return back()->with('error', 'Hồ sơ đã được ký xác nhận kết thúc và không thể thay đổi lịch hẹn.');
        }

        $graduation->update([
            'appointment_booked' => true,
            'appointment_name' => trim($request->appointment_name),
            'appointment_phone' => trim($request->appointment_phone),
            'appointment_email' => trim($request->appointment_email),
            'appointment_team' => trim($request->appointment_team ?? 'Gặp hỗ trợ viên'),
            'appointment_service' => trim($request->appointment_service ?? 'Thực tập sinh'),
            'appointment_date' => trim($request->appointment_date),
            'appointment_time' => trim($request->appointment_time),
            'appointment_status' => 'pending',
        ]);

        return redirect()->route('azmedia.graduation.index', ['code' => $graduation->graduation_code])
            ->with('success', '🎉 Đặt lịch hẹn nộp bài thành công trên Cổng AZ SUPPORT! Hệ thống sẽ xử lý kết quả trong 3 - 7 ngày làm việc.');
    }

    /**
     * Xử lý Bước 4: Đăng ký thực tập 1+1 trên Cổng AZ SUPPORT (Mô phỏng chuẩn ảnh 3 & 4)
     */
    public function submitReferral(Request $request)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Vui lòng đăng nhập tài khoản thực tập sinh để giới thiệu 1+1.');
        }

        $request->validate([
            'graduation_code' => 'required|string',
            'referral_full_info' => 'required|string|max:255',
            'referral_phone' => 'required|string|max:20',
            'referral_email' => 'required|email|max:150',
            'referral_school' => 'required|string|max:150',
            'referral_major' => 'required|string|max:150',
            'referral_position' => 'required|string|max:150',
            'cv_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // tối đa 10MB
        ], [
            'referral_full_info.required' => 'Vui lòng điền Họ và tên (Tên người nộp + Tên người giới thiệu đợt sau A).',
            'referral_phone.required' => 'Vui lòng điền Số điện thoại.',
            'referral_email.required' => 'Vui lòng điền Email.',
            'referral_school.required' => 'Vui lòng điền Trường.',
            'referral_major.required' => 'Vui lòng điền Ngành.',
            'referral_position.required' => 'Vui lòng điền Vị trí thực tập.',
            'cv_file.max' => 'File tải lên không được vượt quá 10MB.',
            'cv_file.mimes' => 'Hệ thống chỉ nhận file định dạng PDF, JPG, PNG hoặc DOC/DOCX.',
        ]);

        $graduation = $this->findInternGraduation($request->graduation_code);
        if ($graduation->completion_confirmed_at) {
            return back()->with('error', 'Hồ sơ đã được ký xác nhận kết thúc và không thể thay đổi thông tin 1+1.');
        }

        $filePath = $graduation->referral_cv_file;

        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');
            $fileName = 'referral_' . time() . '_' . Str::slug($graduation->graduation_code) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/referrals');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/referrals/' . $fileName;
        }

        $graduation->update([
            'referral_completed' => true,
            'referral_full_info' => trim($request->referral_full_info),
            'referral_phone' => trim($request->referral_phone),
            'referral_email' => trim($request->referral_email),
            'referral_school' => trim($request->referral_school),
            'referral_major' => trim($request->referral_major),
            'referral_position' => trim($request->referral_position),
            'referral_cv_file' => $filePath,
            'referral_status' => 'submitted',
        ]);

        return redirect()->route('azmedia.graduation.index', ['code' => $graduation->graduation_code])
            ->with('success', '✅ Đã hoàn thành mục 1+1: Giới thiệu ứng viên thành công cho AZ Homes & HCNS!');
    }

    /**
     * Cập nhật toàn bộ tiến độ / checklist chuẩn đầu ra của TTS
     */
    public function updateChecklist(Request $request)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Vui lòng đăng nhập tài khoản thực tập sinh.');
        }

        $channels = ['map1', 'map2', 'page_homes', 'page_media', 'page_hr'];
        $request->validate(['review_channel' => 'nullable|in:' . implode(',', $channels)]);
        $reviewChannel = $request->input('review_channel');
        $rules = [
            'graduation_code' => 'required|string',
            'survey_proof_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'report_draft_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'report_final_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'word_report_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'video_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'personal_video_link' => ['nullable', 'required_if:personal_video_submitted,1', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'group_video_link' => ['nullable', 'required_if:group_video_submitted,1', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'review_proof_link' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'review_evidence_links' => 'nullable|array',
        ];
        if ($reviewChannel) {
            $rules = ['graduation_code' => 'required|string', 'review_evidence_links' => 'required|array'];
        }
        foreach ($reviewChannel ? [$reviewChannel] : $channels as $channel) {
            $rules["review_evidence_links.{$channel}"] = [$reviewChannel ? 'required' : 'nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'];
        }
        $request->validate($rules, [
            'review_evidence_links.*.required' => 'Vui lòng dán link minh chứng của kênh này trước khi nộp.',
            'review_evidence_links.*.url' => 'Link minh chứng chưa hợp lệ. Vui lòng dán đầy đủ đường dẫn https://...',
        ]);

        $graduation = $this->findInternGraduation($request->graduation_code);

        if ($graduation->completion_confirmed_at && $graduation->status !== 'needs_update') {
            return back()->with('error', 'Hồ sơ đã được ký xác nhận kết thúc. Vui lòng liên hệ Ban Điều Hành nếu cần điều chỉnh.');
        }

        if ($reviewChannel) {
            $links = $graduation->review_evidence_links ?? [];
            $links[$reviewChannel] = trim($request->input("review_evidence_links.{$reviewChannel}"));
            $graduation->review_evidence_links = $links;
            $graduation->{'review_' . $reviewChannel} = $request->has('review_' . $reviewChannel);
            if ($graduation->status === 'needs_update') {
                $graduation->completion_signature = null;
                $graduation->completion_confirmed_at = null;
                $graduation->status = 'in_progress';
            }
            $graduation->save();
            return redirect()->to(route('azmedia.graduation.index', ['code' => $graduation->graduation_code]) . '#section-reviews')
                ->with('success', 'Đã lưu minh chứng riêng cho kênh vừa nộp.');
        }

        $links = $graduation->review_evidence_links ?? [];
        foreach ($channels as $channel) {
            if ($request->filled("review_evidence_links.{$channel}")) {
                $links[$channel] = trim($request->input("review_evidence_links.{$channel}"));
            }
        }
        $graduation->review_evidence_links = $links ?: null;

        $graduation->survey_1_completed = $request->has('survey_1_completed');
        $graduation->survey_2_completed = $request->has('survey_2_completed');
        $graduation->survey_proof_link = $request->survey_proof_link ? trim($request->survey_proof_link) : $graduation->survey_proof_link;

        $graduation->report_draft_submitted = $request->has('report_draft_submitted');
        $graduation->report_final_submitted = $request->has('report_final_submitted');
        $graduation->hard_copy_submitted = $request->has('hard_copy_submitted');
        $graduation->report_draft_link = $request->report_draft_link ? trim($request->report_draft_link) : $graduation->report_draft_link;
        $graduation->report_final_link = $request->report_final_link ? trim($request->report_final_link) : $graduation->report_final_link;
        $graduation->report_notes = $request->report_notes ? trim($request->report_notes) : $graduation->report_notes;

        $graduation->word_report_submitted = $request->has('word_report_submitted');
        $graduation->word_report_link = $request->word_report_link ? trim($request->word_report_link) : $graduation->word_report_link;

        $hasSplitVideos = $request->filled('personal_video_link') || $request->filled('group_video_link')
            || $request->has('personal_video_submitted') || $request->has('group_video_submitted')
            || $graduation->personal_video_submitted !== null || $graduation->group_video_submitted !== null;
        foreach ($hasSplitVideos ? ['personal', 'group'] : [] as $type) {
            $linkField = $type . '_video_link';
            $consentField = $type . '_video_consent';
            $publicField = $type . '_video_public';
            $link = trim((string) $request->input($linkField));
            $consent = $request->boolean($consentField);
            if ($link !== (string) $graduation->{$linkField} || !$consent || !$request->has($type . '_video_submitted')) {
                $graduation->{$publicField} = false;
            }
            $graduation->{$linkField} = $link ?: null;
            $graduation->{$consentField} = $consent;
            $graduation->{$type . '_video_submitted'} = $request->has($type . '_video_submitted');
        }

        $graduation->review_map1 = $request->has('review_map1');
        $graduation->review_map2 = $request->has('review_map2');
        $graduation->review_page_homes = $request->has('review_page_homes');
        $graduation->review_page_media = $request->has('review_page_media');
        $graduation->review_page_hr = $request->has('review_page_hr');
        $graduation->review_proof_link = $request->review_proof_link ? trim($request->review_proof_link) : $graduation->review_proof_link;

        if ($graduation->status === 'needs_update') {
            $graduation->completion_signature = null;
            $graduation->completion_confirmed_at = null;
            $graduation->status = 'in_progress';
        }

        // The signed completion step, not this checklist form, sends the application for review.
        if ($request->has('submit_for_review')) {
            if ($graduation->progress_percent !== 100 || !$graduation->completion_confirmed_at) {
                return back()->with('error', 'Chỉ gửi duyệt được khi checklist, bài test và xác nhận kết thúc đều hoàn tất 100%.');
            }
            $graduation->status = 'pending_review';
        }

        $graduation->save();

        return redirect()->route('azmedia.graduation.index', ['code' => $graduation->graduation_code])
            ->with('success', 'Đã lưu tiến độ chuẩn đầu ra thành công! Hồ sơ của bạn đã được cập nhật.');
    }

    public function submitExitTest(Request $request, $code)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login', [
                'redirect' => route('azmedia.graduation.index', ['code' => $code]),
                'code' => $code,
            ])->with('warning', 'Vui lòng đăng nhập để làm bài kiểm tra đầu ra.');
        }

        $graduation = $this->findInternGraduation($code);
        if ($graduation->completion_confirmed_at || $graduation->status === 'approved') {
            return back()->with('error', 'Hồ sơ đã được xác nhận kết thúc và không thể làm lại bài test.');
        }
        $rules = ['answers' => 'required|array|size:5'];
        foreach (array_keys($this->getExitTestQuestionBank()) as $key) {
            $rules["answers.{$key}"] = 'required|in:A,B,C,D';
        }
        $validated = $request->validate($rules, [
            'answers.required' => 'Vui lòng trả lời đầy đủ 5 câu hỏi.',
            'answers.size' => 'Bài kiểm tra cần đủ 5 câu trả lời.',
            'answers.*.required' => 'Vui lòng chọn đáp án cho tất cả câu hỏi.',
            'answers.*.in' => 'Có đáp án không hợp lệ. Vui lòng kiểm tra và làm lại.',
        ]);

        $questions = $this->getExitTestQuestionBank();
        $score = 0;
        foreach ($questions as $key => $question) {
            if ($validated['answers'][$key] === $question['correct_option']) {
                $score++;
            }
        }

        $graduation->exit_test_answers = $validated['answers'];
        $graduation->exit_test_score = (int) round(($score / count($questions)) * 100);
        $graduation->exit_test_completed_at = Carbon::now();
        $graduation->save();

        return back()->with('success', "Đã ghi nhận bài kiểm tra đầu ra: {$graduation->exit_test_score}/100. Bạn có thể làm lại trước khi ký xác nhận kết thúc.");
    }

    public function confirmCompletion(Request $request, $code)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login', [
                'redirect' => route('azmedia.graduation.index', ['code' => $code]),
                'code' => $code,
            ])->with('warning', 'Vui lòng đăng nhập để ký xác nhận kết thúc.');
        }

        $graduation = $this->findInternGraduation($code);
        if ($graduation->completion_confirmed_at || $graduation->status === 'approved') {
            return back()->with('error', 'Hồ sơ này đã được xác nhận kết thúc.');
        }
        if (!$graduation->isReadyForCompletionConfirmation()) {
            return back()->with('error', 'Bạn cần hoàn thành 100% checklist và đạt 100% bài kiểm tra đầu ra trước khi ký xác nhận.');
        }

        $validated = $request->validate([
            'completion_signature' => [
                'required',
                'string',
                'max:262144',
                'regex:/^data:image\/png;base64,[A-Za-z0-9+\/]+={0,2}$/',
            ],
            'completion_acknowledged' => 'accepted',
        ], [
            'completion_signature.required' => 'Vui lòng ký tên trong khung xác nhận.',
            'completion_signature.regex' => 'Ảnh chữ ký không hợp lệ. Vui lòng ký lại.',
            'completion_acknowledged.accepted' => 'Bạn cần xác nhận đã hoàn tất các nội dung trước khi gửi.',
        ]);

        $signatureData = substr($validated['completion_signature'], strlen('data:image/png;base64,'));
        $signatureBytes = base64_decode($signatureData, true);
        if ($signatureBytes === false || substr($signatureBytes, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return back()->with('error', 'Không đọc được chữ ký. Vui lòng ký lại và thử lại.');
        }

        $graduation->completion_signature = $validated['completion_signature'];
        $graduation->completion_confirmed_at = Carbon::now();
        $graduation->status = 'pending_review';
        $graduation->save();

        return redirect()->route('azmedia.graduation.index', ['code' => $graduation->graduation_code])
            ->with('success', 'Đã ghi nhận chữ ký xác nhận kết thúc. Hồ sơ đạt 100% và đang chờ Ban Điều Hành duyệt.');
    }

    private function findInternGraduation($code)
    {
        $intern = Session::get('intern_user', []);
        abort_unless(!empty($intern['id']), 403, 'Tài khoản TTS không hợp lệ.');

        $graduation = InternGraduation::where('graduation_code', $code)
            ->where('candidate_id', (int) $intern['id'])
            ->firstOrFail();

        if ($graduation->application_id) {
            $application = $graduation->application()->where('candidate_id', $intern['id'])->lockForUpdate()->firstOrFail();
            abort_unless($application->allowsInternFeature(Application::GRADUATION, true), 403);
        } else {
            abort_if(Application::where('candidate_id', $intern['id'])->exists(), 403);
        }

        return $graduation->newQuery()->lockForUpdate()->findOrFail($graduation->id);
    }

    private function getExitTestQuestionBank()
    {
        return [
            'q1' => [
                'question' => 'Theo Cổng Chuẩn Đầu Ra, ba nhóm công việc chính cần hoàn thành là gì?',
                'options' => [
                    'A' => 'Khảo sát; báo cáo 4 bước AZ SUPPORT & giới thiệu 1+1; video và đánh giá 5 kênh',
                    'B' => 'Chỉ nộp CV, phỏng vấn và nhận việc',
                    'C' => 'Chỉ hoàn thành bài test đầu vào',
                    'D' => 'Nộp một bài đăng mạng xã hội',
                ],
                'correct_option' => 'A',
            ],
            'q2' => [
                'question' => 'Bước 1 và bước 2 trong phần nộp báo cáo lần lượt là gì?',
                'options' => [
                    'A' => 'Đặt lịch hẹn và đánh giá 5 kênh',
                    'B' => 'Nộp bản thảo và nộp bản sửa cuối',
                    'C' => 'Làm video và nộp CV',
                    'D' => 'Nộp khảo sát và ký xác nhận',
                ],
                'correct_option' => 'B',
            ],
            'q3' => [
                'question' => 'Mục tiêu giới thiệu 1+1 yêu cầu thực tập sinh làm gì?',
                'options' => [
                    'A' => 'Giới thiệu một sinh viên cho đợt tuyển dụng tiếp theo',
                    'B' => 'Viết một bài đánh giá cho mỗi đồng nghiệp',
                    'C' => 'Đặt hai lịch hẹn AZ SUPPORT',
                    'D' => 'Nộp hai bản CV của chính mình',
                ],
                'correct_option' => 'A',
            ],
            'q4' => [
                'question' => 'Cổng Chuẩn Đầu Ra yêu cầu đánh giá bao nhiêu kênh của công ty?',
                'options' => [
                    'A' => 'Hai kênh',
                    'B' => 'Ba kênh',
                    'C' => 'Bốn kênh',
                    'D' => 'Năm kênh',
                ],
                'correct_option' => 'D',
            ],
            'q5' => [
                'question' => 'Khi checklist chưa đạt 100%, trạng thái nào là chính xác?',
                'options' => [
                    'A' => 'Đã hoàn thành chuẩn đầu ra',
                    'B' => 'Đã được cấp mộc',
                    'C' => 'Cần tiếp tục hoàn thiện; chưa thể ký xác nhận kết thúc',
                    'D' => 'Tự động được Ban Điều Hành duyệt',
                ],
                'correct_option' => 'C',
            ],
        ];
    }

    // =========================================================================
    // PHÂN HỆ QUẢN TRỊ ADMIN / BAN ĐIỀU HÀNH AZ MEDIA (ATS PORTAL)
    // =========================================================================

    /**
     * Danh sách Chuẩn đầu ra TTS trong Admin Portal
     */
    public function adminIndex(Request $request)
    {
        $user = Session::get('portal_user');
        if (!$user) {
            return redirect()->route('azmedia.login')->with('error', 'Vui lòng đăng nhập để truy cập trang quản trị.');
        }

        $query = InternGraduation::with(['candidate', 'application']);

        // Bộ lọc từ khóa
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('graduation_code', 'like', "%{$search}%");
            });
        }

        // Bộ lọc trạng thái
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Bộ lọc trường
        if ($request->filled('school') && $request->school !== 'all') {
            $query->where('school', 'like', "%{$request->school}%");
        }

        // Thống kê
        $totalGraduations = InternGraduation::count();
        $approvedCount = InternGraduation::where('status', 'approved')->count();
        $pendingCount = InternGraduation::where('status', 'pending_review')->count();
        $inProgressCount = InternGraduation::where('status', 'in_progress')->count();
        $appointmentCount = InternGraduation::where('appointment_booked', true)->count();
        $referralCount = InternGraduation::where('referral_completed', true)->count();

        $graduations = $query->latest()->paginate(15)->appends($request->query());

        // Lấy danh sách các trường đại học để làm dropdown
        $schools = InternGraduation::whereNotNull('school')->distinct()->pluck('school');

        return view('azmedia.portal.graduations.index', compact(
            'user',
            'graduations',
            'totalGraduations',
            'approvedCount',
            'pendingCount',
            'inProgressCount',
            'appointmentCount',
            'referralCount',
            'schools'
        ));
    }

    /**
     * Chi tiết hồ sơ Chuẩn đầu ra của 1 TTS
     */
    public function adminDetail($id)
    {
        $user = Session::get('portal_user');
        if (!$user) {
            return redirect()->route('azmedia.login')->with('error', 'Vui lòng đăng nhập để truy cập trang quản trị.');
        }

        $graduation = InternGraduation::with(['candidate', 'application.position'])->findOrFail($id);
        $config = $this->getGraduationConfig();
        $exitTestQuestions = $this->getExitTestQuestionBank();

        return view('azmedia.portal.graduations.detail', compact('user', 'graduation', 'config', 'exitTestQuestions'));
    }

    /**
     * Cập nhật trạng thái duyệt & nhận xét của BĐH
     */
    public function adminUpdateStatus(Request $request, $id)
    {
        $user = Session::get('portal_user');
        if (!$user) {
            return redirect()->route('azmedia.login')->with('error', 'Vui lòng đăng nhập.');
        }

        $request->validate([
            'status' => 'required|in:in_progress,pending_review,approved,needs_update',
            'admin_notes' => 'nullable|string',
        ]);

        $graduation = InternGraduation::findOrFail($id);
        if ($graduation->application_id) {
            Application::lockForUpdate()->findOrFail($graduation->application_id);
        }
        $graduation = InternGraduation::lockForUpdate()->findOrFail($id);
        if (in_array($request->status, ['pending_review', 'approved'], true) && $graduation->progress_percent !== 100) {
            return back()->with('error', 'Chỉ chuyển sang chờ duyệt hoặc đạt chuẩn khi hồ sơ đã đủ 100%, gồm bài test và chữ ký xác nhận.');
        }

        $graduation->status = $request->status;
        $graduation->admin_notes = $request->admin_notes ? trim($request->admin_notes) : null;

        if ($request->status === 'approved') {
            $graduation->approved_by = $user['name'] ?? 'Lê Đình Quang (BĐH)';
            $graduation->approved_at = Carbon::now();
        } else {
            $graduation->approved_by = null;
            $graduation->approved_at = null;
        }

        if (in_array($request->status, ['in_progress', 'needs_update'], true)) {
            $graduation->completion_signature = null;
            $graduation->completion_confirmed_at = null;
        }

        $graduation->save();

        return back()->with('success', "Đã cập nhật trạng thái chuẩn đầu ra thành công cho thực tập sinh {$graduation->student_name}!");
    }

    /**
     * Toggle nhanh từng tiêu chí (AJAX / POST)
     */
    public function adminToggleItem(Request $request, $id)
    {
        $user = Session::get('portal_user');
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $field = $request->get('field');
        $validFields = [
            'survey_1_completed', 'survey_2_completed',
            'report_draft_submitted', 'report_final_submitted', 'hard_copy_submitted',
            'appointment_booked', 'referral_completed',
            'word_report_submitted', 'personal_video_submitted', 'group_video_submitted',
            'review_map1', 'review_map2', 'review_page_homes', 'review_page_media', 'review_page_hr'
        ];

        if (!in_array($field, $validFields)) {
            return response()->json(['success' => false, 'message' => 'Trường không hợp lệ'], 400);
        }

        $graduation = InternGraduation::findOrFail($id);
        if ($graduation->status === 'approved') {
            return response()->json(['success' => false, 'message' => 'Không thể sửa checklist đã được duyệt.'], 409);
        }

        $graduation->{$field} = !$graduation->{$field};
        if (in_array($field, ['personal_video_submitted', 'group_video_submitted'], true) && !$graduation->{$field}) {
            $graduation->{str_replace('_submitted', '_public', $field)} = false;
        }
        if ($graduation->completion_confirmed_at) {
            $graduation->completion_signature = null;
            $graduation->completion_confirmed_at = null;
            $graduation->status = 'in_progress';
        }
        $graduation->save();

        return response()->json([
            'success' => true,
            'field' => $field,
            'value' => $graduation->{$field},
            'progress' => $graduation->progress_percent
        ]);
    }

    public function withdrawVideoConsent(Request $request, $code)
    {
        $data = $request->validate(['type' => 'required|in:personal,group']);
        $graduation = InternGraduation::where('graduation_code', $code)
            ->where('candidate_id', $request->session()->get('intern_authenticated_id'))->firstOrFail();
        $graduation->{$data['type'] . '_video_consent'} = false;
        $graduation->{$data['type'] . '_video_public'} = false;
        $graduation->save();
        return back()->with('success', 'Đã rút đồng ý chia sẻ và ẩn video khỏi trang Review.');
    }

    public function updateVideoPublication(Request $request, $id)
    {
        $data = $request->validate(['type' => 'required|in:personal,group', 'publish' => 'required|boolean']);
        $graduation = InternGraduation::findOrFail($id);
        $type = $data['type'];
        if ($data['publish'] && (!$graduation->{$type . '_video_submitted'} || !$graduation->{$type . '_video_link'} || !$graduation->{$type . '_video_consent'})) {
            return back()->with('error', 'Chỉ có thể công khai video đã nộp, có đường dẫn và được thực tập sinh đồng ý chia sẻ.');
        }
        $graduation->{$type . '_video_public'} = (bool) $data['publish'];
        $graduation->save();
        return back()->with('success', $data['publish'] ? 'Video đã được công khai trên trang Review.' : 'Video đã được ẩn khỏi trang Review.');
    }

    /**
     * Tải file CV ứng viên 1+1
     */
    public function adminDownloadCV($id)
    {
        $graduation = InternGraduation::findOrFail($id);

        if (!$graduation->referral_cv_file || !file_exists(public_path($graduation->referral_cv_file))) {
            return back()->with('error', 'Không tìm thấy file CV hoặc ứng viên chưa upload file.');
        }

        return response()->download(public_path($graduation->referral_cv_file));
    }
}
