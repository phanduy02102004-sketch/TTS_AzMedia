<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Admin;
use App\Models\InternshipPosition;
use App\Models\Candidate;
use App\Models\Application;
use App\Models\Evaluation;
use App\Models\CandidateTest;
use App\Models\TestQuestion;
use App\Models\EmailTemplate;
use App\Models\EmailLog;
use App\Models\Role;
use App\Mail\AZMediaEmail;
use PDF;

class AZMediaATSController extends Controller
{
    /**
     * Trang đăng nhập Portal nội bộ
     */
    public function loginPage()
    {
        return view('azmedia.portal.login');
    }

    /**
     * Xử lý đăng nhập
     */
    public function processLogin(Request $request)
    {
        $identifier = $request->input('username', $request->input('email'));
        $request->merge([
            'username' => is_string($identifier) ? trim($identifier) : $identifier,
        ]);

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập hoặc email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $account = Admin::where('email', $request->username)
            ->orWhere('name', $request->username)
            ->get()
            ->first(function ($admin) use ($request) {
                return ($admin->status ?? 'active') === 'active'
                    && Hash::check($request->password, $admin->password);
            });

        if ($account) {
            $request->session()->regenerate();
            Session::put('portal_authenticated_id', $account->id);
            Session::put('portal_user', [
                'id' => $account->id,
                'name' => $account->name,
                'email' => $account->email,
                'role' => $account->role ?? 'staff',
            ]);
            return redirect()->route('azmedia.portal.dashboard')->with('success', "Chào mừng {$account->name} đăng nhập thành công!");
        }

        return back()->withInput($request->only('username'))->with('error', 'Tên đăng nhập, email hoặc mật khẩu không chính xác.');
    }



    /**
     * Tải xuống báo cáo công việc tuần theo mẫu chuẩn
     */
    public function downloadWeeklyReport(Request $request)
    {
        $week = (int) $request->get('week', 5);
        $filename = ($week === 4) ? "Bao_Cao_Tuan_AZHR_Tuan4.docx" : "Bao_Cao_Tuan_AZHR_Tuan5.docx";
        $downloadName = ($week === 4) ? "Bao_Cao_Cong_Viec_Tuan_4_AZHR.docx" : "Bao_Cao_Cong_Viec_Tuan_5_AZHR.docx";
        $filePath = public_path("downloads/{$filename}");

        if (!file_exists($filePath)) {
            $scriptName = ($week === 4) ? 'generate_report.py' : 'generate_report_tuan5.py';
            $scriptPath = base_path($scriptName);
            exec("python " . escapeshellarg($scriptPath));
        }

        if (!file_exists($filePath)) {
            return back()->with('error', 'Không tìm thấy file báo cáo. Vui lòng thử lại.');
        }

        return response()->download($filePath, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    /**
     * Đăng xuất
     */
    public function logout()
    {
        Session::forget(['portal_user', 'portal_authenticated_id']);
        return redirect()->route('azmedia.login')->with('success', 'Bạn đã đăng xuất an toàn.');
    }

    /**
     * Helper kiểm tra phân quyền & lấy user hiện tại
     */
    private function getCurrentUser()
    {
        return Session::get('portal_user');
    }

    /**
     * 1. Dashboard & Thống kê Phân tích Tuyển dụng
     */
    public function dashboard()
    {
        $user = $this->getCurrentUser();

        // Thống kê tổng số
        $totalPositions = InternshipPosition::count();
        $totalApplications = Application::count();
        $totalInterviews = Application::where('status', 'interviewing')->count();
        $totalOffers = Application::where('status', 'offered')->count();
        $totalTested = Application::where('status', 'tested')->count();

        // Thống kê Funnel Pipeline
        $pipelineStages = [
            'applied' => ['label' => 'Nộp đơn', 'count' => Application::where('status', 'applied')->count(), 'color' => '#3b82f6'],
            'screening' => ['label' => 'Duyệt CV', 'count' => Application::where('status', 'screening')->count(), 'color' => '#f59e0b'],
            'test_sent' => ['label' => 'Đã gửi Test', 'count' => Application::where('status', 'test_sent')->count(), 'color' => '#6366f1'],
            'tested' => ['label' => 'Đã làm Test', 'count' => Application::where('status', 'tested')->count(), 'color' => '#8b5cf6'],
            'interviewing' => ['label' => 'Phỏng vấn', 'count' => Application::where('status', 'interviewing')->count(), 'color' => '#ea580c'],
            'offered' => ['label' => 'Nhận TTS', 'count' => Application::where('status', 'offered')->count(), 'color' => '#10b981'],
            'rejected' => ['label' => 'Từ chối', 'count' => Application::where('status', 'rejected')->count(), 'color' => '#f43f5e'],
        ];

        // Thống kê số lượng CV theo vị trí
        $positionsData = InternshipPosition::withCount('applications')->get();

        // Thống kê nguồn ứng viên theo trường ĐH/CĐ
        $universitiesData = Candidate::select('university', \DB::raw('count(*) as count'))
            ->groupBy('university')
            ->orderBy('count', 'desc')
            ->get();

        // Ứng viên mới nộp gần đây
        $recentApplications = Application::with(['candidate', 'position', 'testResult'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('azmedia.portal.dashboard', compact(
            'user', 'totalPositions', 'totalApplications', 'totalInterviews',
            'totalOffers', 'totalTested', 'pipelineStages', 'positionsData',
            'universitiesData', 'recentApplications'
        ));
    }

    /**
     * 2. Quản lý Pipeline dạng Bảng Kanban
     */
    public function kanban()
    {
        $user = $this->getCurrentUser();

        $columns = [
            'applied' => [
                'title' => 'Nộp đơn',
                'badge' => 'bg-blue-100 text-blue-800 border-blue-300',
                'items' => Application::with(['candidate', 'position', 'testResult'])->where('status', 'applied')->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'screening' => [
                'title' => 'Chờ duyệt',
                'badge' => 'bg-amber-100 text-amber-800 border-amber-300',
                'items' => Application::with(['candidate', 'position', 'testResult'])->where('status', 'screening')->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'interviewing' => [
                'title' => 'Đang phỏng vấn',
                'badge' => 'bg-orange-100 text-orange-800 border-orange-300',
                'items' => Application::with(['candidate', 'position', 'evaluations'])->where('status', 'interviewing')->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'test_sent' => [
                'title' => 'Làm bài test',
                'badge' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                'items' => Application::with(['candidate', 'position', 'testResult'])->whereIn('status', ['test_sent', 'tested'])->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'active' => [
                'title' => 'Đang thực tập',
                'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'items' => Application::with(['candidate', 'position', 'evaluations', 'graduation'])
                    ->where('status', '!=', 'rejected')
                    ->where(function ($query) {
                        $query->where('internship_status', 'active')
                            ->orWhere(function ($query) {
                                $query->whereNull('internship_status')
                                    ->where('status', 'offered')
                                    ->whereDoesntHave('graduation', function ($query) {
                                        $query->where('status', 'approved');
                                    });
                            });
                    })
                    ->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'completed' => [
                'title' => 'Hoàn thành',
                'badge' => 'bg-teal-100 text-teal-800 border-teal-300',
                'items' => Application::with(['candidate', 'position', 'graduation'])
                    ->where('status', '!=', 'rejected')
                    ->where(function ($query) {
                        $query->where('internship_status', 'completed')
                            ->orWhere(function ($query) {
                                $query->whereNull('internship_status')
                                    ->whereHas('graduation', function ($query) {
                                        $query->where('status', 'approved');
                                    });
                            });
                    })
                    ->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'ended' => [
                'title' => 'Kết thúc',
                'badge' => 'bg-slate-200 text-slate-700 border-slate-300',
                'items' => Application::with(['candidate', 'position'])
                    ->where('internship_status', 'ended')
                    ->where('status', '!=', 'rejected')
                    ->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
            'rejected' => [
                'title' => 'Từ chối',
                'badge' => 'bg-rose-100 text-rose-800 border-rose-300',
                'items' => Application::with(['candidate', 'position'])->where('status', 'rejected')->orderByDesc('created_at')->orderByDesc('id')->get(),
            ],
        ];

        return view('azmedia.portal.kanban', compact('user', 'columns'));
    }

    /**
     * 3. Danh sách hồ sơ ứng viên dạng Bảng (Table View) & Bộ lọc nâng cao
     */
    public function applications(Request $request)
    {
        $user = $this->getCurrentUser();
        $query = Application::with(['candidate', 'position', 'testResult', 'evaluations']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('position_id') && $request->position_id !== 'all') {
            $query->where('position_id', $request->position_id);
        }

        $university = $request->query('university');
        if (is_string($university) && $university !== '' && $university !== 'all') {
            $query->whereHas('candidate', fn ($candidate) => $candidate->where('university', $university));
        }

        if ($request->filled('search')) {
            $keyword = trim($request->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('application_code', 'like', "%{$keyword}%")
                  ->orWhereHas('candidate', function ($cq) use ($keyword) {
                      $cq->where('name', 'like', "%{$keyword}%")
                         ->orWhere('email', 'like', "%{$keyword}%")
                         ->orWhere('phone', 'like', "%{$keyword}%")
                         ->orWhere('student_code', 'like', "%{$keyword}%")
                         ->orWhere('major', 'like', "%{$keyword}%")
                         ->orWhere('class_name', 'like', "%{$keyword}%")
                         ->orWhere('university', 'like', "%{$keyword}%");
                  });
            });
        }

        // Mentor role RBAC: chỉ xem ứng viên thuộc chuyên môn nếu cần
        if ($user['role'] === 'mentor') {
            // Mentor có thể lọc xem các đơn CNTT / Kỹ thuật
        }

        $applications = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();
        $positions = InternshipPosition::all();
        $universities = Candidate::query()->whereNotNull('university')->where('university', '<>', '')
            ->distinct()->orderBy('university')->pluck('university');

        return view('azmedia.portal.applications', compact('user', 'applications', 'positions', 'universities'));
    }

    /**
     * 4. Chi tiết ứng viên (Candidate Profile & Scorecard & PDF Preview)
     */
    public function candidateDetail($id)
    {
        $user = $this->getCurrentUser();
        $application = Application::with(['candidate', 'position', 'testResult', 'evaluations', 'emailLogs', 'assignedMentor', 'accessGrant', 'graduation'])
            ->findOrFail($id);

        $mentors = Admin::where('role', 'mentor')->orWhere('role', 'admin')->get();
        $templates = EmailTemplate::all();

        $hasAttendance = $user['role'] === 'admin' && (
            $application->candidate->attendancePeriods()->exists() || $application->candidate->attendances()->exists()
        );

        return view('azmedia.portal.candidate_detail', compact('user', 'application', 'mentors', 'templates', 'hasAttendance'));
    }

    public function updateInternAccess(Request $request, $id)
    {
        $validated = $request->validateWithBag('internAccess', [
            'internship_status' => ['required', Rule::in(array_merge(['automatic'], array_keys(Application::INTERNSHIP_STATUSES)))],
            'permission_mode' => ['required', Rule::in(['custom', 'default'])],
            'intern_permissions' => ['sometimes', 'array', 'max:' . count(Application::INTERN_FEATURES)],
            'intern_permissions.*' => ['required', 'integer', 'distinct', Rule::in(array_keys(Application::INTERN_FEATURES))],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $application = Application::lockForUpdate()->findOrFail($id);
            $application->update([
                'internship_status' => $validated['internship_status'] === 'automatic' ? null : $validated['internship_status'],
                'intern_permissions' => $validated['permission_mode'] === 'default'
                    ? null : array_values(array_map('intval', $validated['intern_permissions'] ?? [])),
            ]);
        }, 3);

        return redirect()->route('azmedia.portal.candidate.detail', $id)->withFragment('intern-access')
            ->with('success', 'Đã lưu phân quyền và trạng thái thực tập.');
    }

    /**
     * Cho phép ứng viên làm lại bài đánh giá năng lực.
     */
    public function resetCandidateTest($id)
    {
        $application = Application::with('candidate', 'testResult')->findOrFail($id);

        abort_unless($application->testEligible(true), 403);

        if ($application->testResult) {
            $application->testResult->delete();
        }

        $pdfPath = public_path("uploads/test_results/Bai_Test_AZ_{$application->application_code}.pdf");
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

        if ($application->status === 'tested') {
            $application->update(['status' => 'test_sent', 'stage_step' => 3]);
        }

        return back()->with('success', "Đã mở lại bài test cho ứng viên {$application->candidate->name}. Ứng viên có thể truy cập lại link làm bài.");
    }

    /**
     * Xem trực tiếp file PDF CV (Embedded PDF Viewer)
     */
    public function viewCV($id)
    {
        $application = Application::findOrFail($id);
        $path = public_path($application->cv_path);

        if (!file_exists($path)) {
            // Thử tìm trong uploads/cvs
            $fallback = public_path('uploads/cvs/CV_Nguyen_Nhat_Linh_An_24CNTT1A.pdf');
            if (file_exists($fallback)) {
                return response()->file($fallback, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $application->cv_filename . '"'
                ]);
            }
            abort(404, 'Không tìm thấy file CV trên máy chủ.');
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $application->cv_filename . '"'
        ]);
    }

    /**
     * Xem trực tiếp hoặc tải file PDF kết quả bài test Phần 1, 2, 3, 4 (Dành cho Admin / HR / Mentor)
     */
    public function viewTestPDF($id, Request $request)
    {
        $application = Application::with(['candidate', 'position', 'testResult'])->findOrFail($id);

        if (!$application->testResult || !$application->testResult->completed_at) {
            return back()->with('error', 'Ứng viên này chưa hoàn thành bài test đánh giá năng lực.');
        }

        $filename = "Bai_Test_AZ_{$application->application_code}.pdf";
        $filePath = public_path("uploads/test_results/{$filename}");

        $templatePath = resource_path('views/azmedia/pdf/test_result_pdf.blade.php');
        $templateHash = hash_file('sha256', $templatePath);
        if ($templateHash === false) {
            throw new \RuntimeException('Không thể đọc mẫu báo cáo PDF kết quả bài test.');
        }

        $hashDirectory = storage_path('app/test_result_template_hashes');
        $hashPath = $hashDirectory . DIRECTORY_SEPARATOR . sha1($application->application_code) . '.sha256';
        $cachedTemplateHash = '';
        if (is_file($hashPath)) {
            $cachedTemplateHash = file_get_contents($hashPath);
            if ($cachedTemplateHash === false) {
                throw new \RuntimeException('Không thể đọc phiên bản mẫu báo cáo PDF đã lưu.');
            }
            $cachedTemplateHash = trim($cachedTemplateHash);
        }

        if (!file_exists($filePath) || !hash_equals($templateHash, $cachedTemplateHash)) {
            $dir = public_path('uploads/test_results');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $pdf = PDF::loadView('azmedia.pdf.test_result_pdf', compact('application'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'tempDir' => public_path(),
                    'chroot'  => public_path(),
                    'isRemoteEnabled' => true,
                ]);
            $pdf->save($filePath);

            if (!is_dir($hashDirectory) && !mkdir($hashDirectory, 0755, true) && !is_dir($hashDirectory)) {
                throw new \RuntimeException('Không thể tạo thư mục lưu phiên bản mẫu báo cáo PDF.');
            }
            if (file_put_contents($hashPath, $templateHash, LOCK_EX) === false) {
                throw new \RuntimeException('Không thể lưu phiên bản mẫu báo cáo PDF.');
            }
        }

        if ($request->has('download')) {
            return response()->download($filePath, "Bai_Test_AZHR_{$application->application_code}_{$application->candidate->name}.pdf", [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Cập nhật trạng thái ứng viên (Workflow)
     */
    public function statusUpdatePage($id)
    {
        return redirect()->route('azmedia.portal.candidate.detail', $id)
            ->with('warning', 'Để cập nhật trạng thái, vui lòng sử dụng biểu mẫu trên hồ sơ ứng viên.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:applied,screening,test_sent,tested,interviewing,offered,rejected']);
        $status = $request->input('status');
        $reason = $request->input('rejection_reason');
        [$application, $notify] = DB::transaction(function () use ($id, $status, $reason) {
            $application = Application::lockForUpdate()->findOrFail($id);
            $notify = $application->status !== $status || !$application->activitiesOpen();
            $application->status = $status;
            $application->stage_step = ['applied'=>1, 'screening'=>2, 'test_sent'=>3, 'tested'=>3, 'interviewing'=>4, 'offered'=>5, 'rejected'=>0][$status];
            if ($reason) {
                $application->rejection_reason = $reason;
            }
            $application->save();
            if (in_array($status, ['screening', 'test_sent', 'offered'], true)) {
                $application->approveActivities(session('portal_authenticated_id'));
            } elseif (in_array($status, ['applied', 'rejected'], true)) {
                $application->accessGrant()->delete();
            }
            return [$application, $notify];
        });

        $templates = ['screening'=>'test_invitation', 'test_sent'=>'test_invitation', 'offered'=>'offer_congrats', 'rejected'=>'thank_you_rejection'];
        $mailOk = !$notify || !isset($templates[$status]) || $this->triggerAutomationEmail($application, $templates[$status]);
        $message = $mailOk ? 'Đã cập nhật hồ sơ.' : 'Đã lưu quyết định. Gửi email chưa thành công, vui lòng gửi lại.';
        if ($request->ajax()) {
            return response()->json(['success'=>true, 'message'=>$message, 'status'=>$status, 'mail_ok'=>$mailOk]);
        }
        return back()->with($mailOk ? 'success' : 'error', $message);
    }

    public function sendCandidateResponse(Request $request, $id)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:30000'],
            'result' => ['required', Rule::in(['none', 'offered', 'rejected'])],
        ]);
        $body = $this->sanitizeResponseHtml($data['body']);
        if (trim(html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8')) === '') {
            return back()->withInput()->withErrors(['body' => 'Vui lòng nhập nội dung email.']);
        }
        $application = Application::with(['candidate', 'position'])->findOrFail($id);
        $status = 'sent';
        try {
            Mail::to($application->candidate->email, $application->candidate->name)
                ->send(new AZMediaEmail($data['subject'], $body, $application->candidate->name));
            if (Mail::failures()) { $status = 'failed'; }
        } catch (\Throwable $e) {
            $status = 'failed';
            Log::error('Không gửi được phản hồi ứng viên', ['application_id' => $id, 'error' => $e->getMessage()]);
        }
        EmailLog::create([
            'application_id' => $application->id,
            'recipient_email' => $application->candidate->email,
            'recipient_name' => $application->candidate->name,
            'template_code' => 'custom_response',
            'subject' => $data['subject'],
            'body_preview' => mb_substr(strip_tags($body), 0, 500, 'UTF-8'),
            'status' => $status,
            'sent_at' => now(),
        ]);
        if ($status !== 'sent') {
            return back()->withInput()->with('error', 'Gửi email thất bại. Nội dung vẫn được giữ lại để thử lại.');
        }
        if ($data['result'] !== 'none') {
            DB::transaction(function () use ($id, $data) {
                $application = Application::lockForUpdate()->findOrFail($id);
                $application->update(['status' => $data['result'], 'stage_step' => $data['result'] === 'offered' ? 5 : 0]);
                if ($data['result'] === 'offered') {
                    $application->approveActivities(session('portal_authenticated_id'));
                } else {
                    $application->accessGrant()->delete();
                }
            });
        }
        return redirect()->route('azmedia.portal.candidate.detail', $id)->with('success', 'Đã gửi email phản hồi và lưu kết quả đã chọn.');
    }

    private function sanitizeResponseHtml(string $html): string
    {
        $document = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $document->documentElement;
        $allowed = ['div', 'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'blockquote'];
        $clean = function ($node) use (&$clean, $allowed) {
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE) {
                    if (!in_array(strtolower($child->nodeName), $allowed, true)) {
                        $node->replaceChild($node->ownerDocument->createTextNode($child->textContent), $child);
                        continue;
                    }
                    while ($child->attributes->length) { $child->removeAttributeNode($child->attributes->item(0)); }
                    $clean($child);
                } elseif ($child->nodeType !== XML_TEXT_NODE) {
                    $node->removeChild($child);
                }
            }
        };
        $clean($root);
        $result = '';
        foreach ($root->childNodes as $child) { $result .= $document->saveHTML($child); }
        return $result;
    }

    public function autoApproveAll()
    {
        $count = 0;
        $failed = 0;
        Application::whereIn('status', ['applied', 'screening'])->chunkById(100, function ($applications) use (&$count, &$failed) {
            foreach ($applications as $row) {
                $application = DB::transaction(function () use ($row) {
                    $application = Application::whereKey($row->id)->lockForUpdate()->first();
                    if (!$application || !in_array($application->status, ['applied', 'screening'], true)) {
                        return null;
                    }
                    $application->update(['status'=>'test_sent', 'stage_step'=>3]);
                    $application->approveActivities(session('portal_authenticated_id'));
                    return $application;
                });
                if ($application) {
                    $count++;
                    if (!$this->triggerAutomationEmail($application, 'test_invitation')) {
                        $failed++;
                    }
                }
            }
        });
        return back()->with($failed ? 'error' : 'success', "Đã duyệt {$count} hồ sơ. Số email gửi lỗi: {$failed}.");
    }

    public function resendEmail(Request $request, $id)
    {
        $request->validate(['template_code' => 'required|exists:email_templates,code']);
        $template = $request->template_code;
        $opensAccess = in_array($template, Application::ACCESS_EMAILS, true);
        // Serialize an invitation with rejection so a late delivery cannot restore revoked access.
        return DB::transaction(function () use ($id, $template, $opensAccess) {
            $application = Application::lockForUpdate()->findOrFail($id);
            if ($opensAccess && $application->status === 'rejected') {
                return back()->with('error', 'Hồ sơ đã bị từ chối. Hãy duyệt lại trước khi gửi lời mời.');
            }
            if (!$this->triggerAutomationEmail($application, $template)) {
                return back()->with('error', 'Gửi email chưa thành công. Vui lòng kiểm tra cấu hình thư và gửi lại.');
            }
            if ($opensAccess) {
                if ($template === 'offer_congrats') {
                    $application->update(['status' => 'offered', 'stage_step' => 5]);
                } elseif (in_array($application->status, ['applied', 'screening'], true)) {
                    $application->update(['status' => 'test_sent', 'stage_step' => 3]);
                }
                $application->approveActivities(session('portal_authenticated_id'));
            }
            return back()->with('success', 'Đã gửi email.');
        });
    }

    /**
     * Điều phối Lịch phỏng vấn (Schedule Interview)
     */
    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'interview_time' => 'required',
            'interview_type' => 'required|in:online,offline',
        ]);

        $application = Application::with(['candidate', 'position'])->findOrFail($id);

        $application->interview_time = $request->interview_time;
        $application->interview_type = $request->interview_type;
        $application->interview_link = $request->interview_link ?? ($request->interview_type === 'online' ? 'https://meet.google.com/azm-interview-' . Str::random(6) : null);
        $application->interview_location = $request->interview_location ?? '84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng';

        // Xử lý phân công Mentor: 3 lựa chọn (Admin, Lê Đình Quang, hoặc Người phụ trách tự điền tên)
        $mentorType = $request->input('mentor_type');
        if ($mentorType === 'admin') {
            $adminUser = Admin::where('name', 'Admin')->first() ?? Admin::where('role', 'admin')->first();
            $application->assigned_mentor_id = $adminUser ? $adminUser->id : 1;
        } elseif ($mentorType === 'le_dinh_quang') {
            $quangUser = Admin::where('name', 'like', '%Lê Đình Quang%')->first();
            $application->assigned_mentor_id = $quangUser ? $quangUser->id : 2;
        } elseif ($mentorType === 'other') {
            $customName = trim($request->input('custom_mentor_name', ''));
            if (!empty($customName)) {
                $customMentor = Admin::firstOrCreate(
                    ['name' => $customName],
                    [
                        'email' => Str::slug($customName) . '@azmedia.com.vn',
                        'password' => bcrypt('12345678'),
                        'role' => 'mentor',
                    ]
                );
                $application->assigned_mentor_id = $customMentor->id;
            } else {
                $quangUser = Admin::where('name', 'like', '%Lê Đình Quang%')->first();
                $application->assigned_mentor_id = $quangUser ? $quangUser->id : 2;
            }
        } elseif ($request->filled('mentor_id')) {
            $application->assigned_mentor_id = $request->mentor_id;
        }

        $application->status = 'interviewing';
        $application->stage_step = 4;
        $application->save();

        if (!$this->triggerAutomationEmail($application, 'interview_invitation')) {
            return back()->with('warning', 'Đã lưu lịch phỏng vấn. Gửi thư mời chưa thành công, bạn có thể gửi lại từ hồ sơ ứng viên.');
        }

        return back()->with('success', 'Đã xếp lịch phỏng vấn và gửi email mời tham dự cho ứng viên.');
    }

    /**
     * Chấm điểm Đánh giá Chuyên môn (Scorecard)
     */
    public function submitScorecard(Request $request, $id)
    {
        $user = $this->getCurrentUser();
        $application = Application::findOrFail($id);

        abort_if($request->input('auto_offer') == 1 && $user['role'] !== 'admin', 403);
        $tech = (float) $request->input('technical_score', 0);
        $logic = (float) $request->input('logic_score', 0);
        $attitude = (float) $request->input('attitude_score', 0);
        $comm = (float) $request->input('communication_score', 0);
        $avg = round(($tech + $logic + $attitude + $comm) / 4, 1);

        Evaluation::updateOrCreate(
            [
                'application_id' => $application->id,
                'evaluator_id' => $user['id'],
            ],
            [
                'evaluator_name' => $user['name'],
                'evaluator_role' => $user['role'] ?? 'mentor',
                'technical_score' => $tech,
                'logic_score' => $logic,
                'attitude_score' => $attitude,
                'communication_score' => $comm,
                'average_score' => $avg,
                'strengths' => $request->strengths,
                'weaknesses' => $request->weaknesses,
                'general_comment' => $request->general_comment,
                'recommendation' => $request->recommendation ?? 'consider',
            ]
        );

        // Nếu đề xuất pass và người chấm quyết định offer
        if ($request->recommendation === 'pass' && $request->auto_offer == 1) {
            DB::transaction(function () use ($application) {
                $application = Application::lockForUpdate()->findOrFail($application->id);
                $application->update(['status' => 'offered', 'stage_step' => 5]);
                $application->approveActivities(session('portal_authenticated_id'));
            });
            if (!$this->triggerAutomationEmail($application, 'offer_congrats')) {
                return back()->with('warning', 'Đã lưu đánh giá và cập nhật kết quả trúng tuyển. Gửi thư chưa thành công, bạn có thể gửi lại từ hồ sơ ứng viên.');
            }
        }

        return back()->with('success', 'Đã lưu bảng điểm Scorecard đánh giá ứng viên thành công!');
    }

    /**
     * Tự động gửi Email thật & Ghi log
     */
    private function triggerAutomationEmail(Application $application, $templateCode)
    {
        $template = EmailTemplate::where('code', $templateCode)->first();
        if (!$template) {
            Log::warning('Thiếu mẫu thư tuyển dụng.', ['template_code' => $templateCode, 'application_id' => $application->id]);
            return false;
        }

        $trackUrl = route('azmedia.candidate.track', ['code' => $application->application_code]);

        $replacements = [
            '{candidate_name}'     => $application->candidate->name,
            '{position_title}'     => $application->position->title,
            '{application_code}'   => $application->application_code,
            '{track_url}'          => $trackUrl,
            '{test_link}'          => route('azmedia.candidate.test', ['code' => $application->application_code]),
            '{interview_time}'     => $application->interview_time
                                        ? date('H:i - d/m/Y', strtotime($application->interview_time))
                                        : 'Sẽ thông báo cụ thể',
            '{interview_link}'     => $application->interview_link ?? 'https://meet.google.com/azm-interview',
            '{interview_location}' => $application->interview_location ?? '84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng',
            '{mentor_name}'        => $application->assignedMentor ? $application->assignedMentor->name : 'Lê Đình Quang (Tổng Giám Đốc)',
        ];

        $subject = str_replace(array_keys($replacements), array_values($replacements), $template->subject);
        $body = str_replace(array_keys($replacements), array_map('e', array_values($replacements)), $template->body_html);
        if (in_array($templateCode, Application::ACCESS_EMAILS, true)) {
            $dashboard = e(route('azmedia.intern.dashboard', ['application' => $application->id]));
            $body .= '<p>Đăng nhập <a href="' . $dashboard . '">tài khoản thực tập sinh</a> để làm bài test đầu vào và điểm danh hằng ngày.</p>';
        }

        // Gửi email thật qua SMTP Gmail
        $emailStatus = 'sent';
        try {
            Mail::to($application->candidate->email, $application->candidate->name)
                ->send(new AZMediaEmail($subject, $body, $application->candidate->name));
            if (Mail::failures()) {
                $emailStatus = 'failed';
            }
        } catch (\Exception $e) {
            $emailStatus = 'failed';
            Log::error("[AZ Media Email] Lỗi gửi email {$templateCode} → {$application->candidate->email}: " . $e->getMessage());
        }

        // Ghi log gửi email
        EmailLog::create([
            'application_id'  => $application->id,
            'recipient_email' => $application->candidate->email,
            'recipient_name'  => $application->candidate->name,
            'template_code'   => $templateCode,
            'subject'         => $subject,
            'body_preview'    => mb_substr(strip_tags($body), 0, 500, 'UTF-8'),
            'status'          => $emailStatus,
            'sent_at'         => now(),
        ]);
        return $emailStatus === 'sent';
    }

    /**
     * Quản lý Vị trí tuyển dụng (CRUD Positions)
     */
    public function positions(Request $request)
    {
        $user = $this->getCurrentUser();
        $filters = $request->validate(['q' => 'nullable|string|max:150', 'status' => 'nullable|in:open,closed']);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? '';
        $allPositions = InternshipPosition::withCount('applications')->latest()->orderByDesc('id')->get();
        $matched = $allPositions->filter(fn ($position) => $search === '' || Str::contains(
            Str::lower(Str::ascii(implode(' ', [$position->title, $position->category, $position->department, $position->location]))),
            Str::lower(Str::ascii($search))
        ));
        $counts = [
            '' => $matched->count(),
            'open' => $matched->where('status', 'open')->count(),
            'closed' => $matched->where('status', 'closed')->count(),
        ];
        $positions = $status === '' ? $matched : $matched->where('status', $status);

        return view('azmedia.portal.positions', compact('user', 'positions', 'search', 'status', 'counts'));
    }

    public function createPosition(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string',
            'category' => 'required|string',
            'stipend' => 'required|string',
        ]);

        $pos = InternshipPosition::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'department' => $request->department,
            'category' => $request->category,
            'location' => $request->location ?? '84 Nguyễn Hữu Dật, Đà Nẵng',
            'type' => $request->type ?? 'part_time',
            'quantity' => (int) ($request->quantity ?? 3),
            'stipend' => $request->stipend,
            'summary' => $request->summary,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'experience_required' => $request->experience_required ?? 'Không yêu cầu kinh nghiệm, ưu tiên sinh viên năm 3, 4',
            'deadline' => $request->deadline ? date('Y-m-d', strtotime($request->deadline)) : now()->addMonths(2),
            'is_featured' => $request->has('is_featured'),
            'status' => 'open',
        ]);

        return back()->with('success', "Đã thêm vị trí tuyển dụng thực tập sinh '{$pos->title}' mới thành công!");
    }

    public function updatePosition(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string',
            'category' => 'required|string',
            'stipend' => 'required|string',
        ]);

        $pos = InternshipPosition::findOrFail($id);

        $pos->update([
            'title' => $request->title,
            'department' => $request->department,
            'category' => $request->category,
            'location' => $request->location ?? $pos->location,
            'type' => $request->type ?? $pos->type,
            'quantity' => (int) ($request->quantity ?? $pos->quantity),
            'stipend' => $request->stipend,
            'summary' => $request->summary ?? $pos->summary,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'experience_required' => $request->experience_required ?? $pos->experience_required,
            'deadline' => $request->deadline ? date('Y-m-d', strtotime($request->deadline)) : $pos->deadline,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status ?? $pos->status,
        ]);

        return back()->with('success', "Đã cập nhật vị trí tuyển dụng '{$pos->title}' thành công!");
    }

    public function deletePosition($id)
    {
        $pos = InternshipPosition::findOrFail($id);
        $title = $pos->title;
        $appCount = $pos->applications()->count();

        if ($appCount) {
            return back()->with('error', 'Vị trí đã có hồ sơ. Hãy đóng tuyển để giữ lịch sử thực tập.');
        }
        $pos->delete();

        return back()->with('success', "Đã xóa vị trí tuyển dụng '{$title}'" . ($appCount > 0 ? " và {$appCount} hồ sơ liên quan." : " thành công!"));
    }

    public function togglePositionStatus($id)
    {
        $pos = InternshipPosition::findOrFail($id);
        $pos->status = ($pos->status === 'open') ? 'closed' : 'open';
        $pos->save();

        return back()->with('success', "Đã thay đổi trạng thái vị trí '{$pos->title}' thành: " . ($pos->status === 'open' ? 'Đang mở' : 'Đã đóng'));
    }

    /**
     * Ngân hàng Câu hỏi Test (Questions Bank)
     */
    public function questions()
    {
        $user = $this->getCurrentUser();
        $questions = TestQuestion::with('position')->latest()->get();
        $positions = InternshipPosition::all();
        return view('azmedia.portal.questions', compact('user', 'questions', 'positions'));
    }

    public function createQuestion(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        TestQuestion::create([
            'position_category' => $request->position_category ?? 'general',
            'position_id' => $request->position_id ?? null,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option,
            'explanation' => $request->explanation,
            'points' => $request->points ?? 10,
        ]);

        return back()->with('success', 'Đã thêm câu hỏi trắc nghiệm mới vào Ngân hàng câu hỏi!');
    }

    public function updateQuestion(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        $q = TestQuestion::findOrFail($id);

        $q->update([
            'position_category' => $request->position_category ?? $q->position_category,
            'position_id' => $request->position_id ?? $q->position_id,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option,
            'explanation' => $request->explanation,
            'points' => (int) ($request->points ?? $q->points),
        ]);

        return back()->with('success', "Đã cập nhật câu hỏi #{$q->id} thành công!");
    }

    public function deleteQuestion($id)
    {
        $q = TestQuestion::findOrFail($id);
        $qId = $q->id;
        $q->delete();

        return back()->with('success', "Đã xóa câu hỏi #{$qId} thành công!");
    }
}
